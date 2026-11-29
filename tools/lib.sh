# shellcheck shell=bash
# Shared by tools/bench.sh, tools/findings.sh and tools/profile/profile.sh (sourced, not run).
#
# Environment:
#   APP=<dir>        the analysed application's root (default: this repository), as written by tools/generate.php
#   PROCESSES=<n>    PHPStan's parallel processes (default 8); DEBUG=1 runs one process with --debug instead
#   PHP=<binary>     default php8.4
#
# A variant is "vendor" (the libraries from vendor/ through phpstan.neon) or the paths of library checkouts, separated
# by commas: each one of orisai/phpstan-trace, orisai/phpstan-nette or orisai/phpstan-spaghetti (told apart by its
# extension.neon), used instead of the installed one, which stays in place for the libraries not named. Each variant
# of each application has its own PHPStan tmpDir, var/tmp/<variant id>, so the stores of two variants never mix.

ROOT=$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)
APP=$(cd "${APP:-$ROOT}" && pwd)
PROCESSES=${PROCESSES:-8}
DEBUG=${DEBUG:-0}
PHP=${PHP:-php8.4}
# The libraries' configurations leave out the tracing core's (PHPStan rejects a file included twice): it comes first.
TRACE_CONFIGS=(extension.neon)
NETTE_CONFIGS=(extension.neon)
SPAGHETTI_CONFIGS=(extension.neon)
# PHPStan changes its output when it detects an agent; every run is started as a human's would be.
AGENT_VARS=(AUGMENT_AGENT AMP_CURRENT_THREAD_ID AI_AGENT CURSOR_TRACE_ID CURSOR_AGENT GEMINI_CLI CODEX_SANDBOX CODEX_THREAD_ID
	OPENCODE_CLIENT OPENCODE CLAUDECODE CLAUDE_CODE REPL_ID)

# The settings PHPStan's own restart would apply, applied directly so that every run of every variant is started the same
# way regardless of php.ini (PHPSTAN_RESTART=manual disables the restart).
php_settings() {
	local version arch turbo
	version=$("$PHP" -r 'echo PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION;')
	arch=$(uname -m)
	[ "$arch" = aarch64 ] && arch=arm64
	turbo=$ROOT/vendor/phpstan/phpstan/turbo-ext/linux-gnu-$arch/phpstan_turbo-$version.so
	PHP_SETTINGS=(-d memory_limit=-1 -d zend.assertions=-1 -d opcache.enable=1 -d opcache.enable_cli=1 -d opcache.jit=disable
		-d opcache.jit_buffer_size=0 -d opcache.validate_timestamps=0 -d opcache.file_update_protection=0
		-d opcache.max_file_size=0 -d opcache.save_comments=1 -d opcache.optimization_level=0x7FFEBFFF
		-d opcache.memory_consumption=256 -d opcache.interned_strings_buffer=64 -d opcache.max_accelerated_files=20000
		-d pcov.enabled=0 -d "extension=$turbo" -d "phpstan_turbo.extension_path=$turbo")
}

# Sets TRACE_LIB, NETTE_LIB and SPAGHETTI_LIB (empty for the installed one), VARIANT_ID and VARIANT_NAME for a variant
# argument.
resolve_variant() {
	local path paths dir names=() ids=()
	TRACE_LIB=
	NETTE_LIB=
	SPAGHETTI_LIB=
	if [ "$1" = vendor ]; then
		VARIANT_NAME=vendor
		VARIANT_ID=vendor
		return
	fi

	IFS=, read -r -a paths <<< "$1"
	for path in "${paths[@]}"; do
		if [ ! -f "$path/extension.neon" ]; then
			echo "not a library checkout (no extension.neon): $path" >&2
			exit 2
		fi

		dir=$(cd "$path" && pwd)
		if grep -qF 'OriPhpstan\Spaghetti\Includes' "$dir/extension.neon"; then
			SPAGHETTI_LIB=$dir
		elif grep -qF 'orisai.trace.configuration:' "$dir/extension.neon"; then
			TRACE_LIB=$dir
		else
			NETTE_LIB=$dir
		fi

		names+=("$(basename "$dir")")
		ids+=("$(basename "$dir")-$(printf '%s' "$dir" | md5sum | cut -c1-8)")
	done

	# shellcheck disable=SC2034 # read by the scripts sourcing this file
	VARIANT_NAME=$(IFS=+; echo "${names[*]}")
	VARIANT_ID=$(IFS=+; echo "${ids[*]}")
}

# Writes the configuration of the resolved variant to $CONF; extra includes are given as arguments.
write_config() {
	local tag=$1 include trace=$ROOT/vendor/orisai/phpstan-trace nette=$ROOT/vendor/orisai/phpstan-nette
	local spaghetti=$ROOT/vendor/orisai/phpstan-spaghetti
	shift
	[ -n "$TRACE_LIB" ] && trace=$TRACE_LIB
	[ -n "$NETTE_LIB" ] && nette=$NETTE_LIB
	[ -n "$SPAGHETTI_LIB" ] && spaghetti=$SPAGHETTI_LIB
	TMP_DIR=$APP/var/tmp/$VARIANT_ID
	CONF=$APP/var/conf/$VARIANT_ID-$tag.neon
	mkdir -p "$(dirname "$CONF")"
	{
		echo 'includes:'
		echo "	- $ROOT/phpstan/extensions.neon"
		for include in "${TRACE_CONFIGS[@]}"; do
			echo "	- $trace/$include"
		done
		for include in "${NETTE_CONFIGS[@]}"; do
			echo "	- $nette/$include"
		done
		for include in "${SPAGHETTI_CONFIGS[@]}"; do
			echo "	- $spaghetti/$include"
		done
		echo "	- $ROOT/phpstan/app.neon"
		for include in "$@"; do
			echo "	- $include"
		done
		echo
		echo 'parameters:'
		echo "	tmpDir: $TMP_DIR"
		echo '	parallel:'
		echo "		maximumNumberOfProcesses: $PROCESSES"
	} > "$CONF"
}

# Prepares the tmpDir for a run kind: first = empty stores, cold = result cache deleted and stores kept, warm = all kept.
prepare_kind() {
	case $1 in
		first) rm -rf "$TMP_DIR" ;;
		cold) rm -f "$TMP_DIR/resultCache.php" ;;
		warm) ;;
		*) echo "unknown run kind: $1 (first, cold or warm)" >&2; exit 2 ;;
	esac
}

load1() {
	cut -d' ' -f1 /proc/loadavg
}

# Runs PHPStan once for the resolved variant with $CONF; stdout to $1, stderr to $2, resource usage to $3
# (wall, user and system seconds, maximum resident set size of the largest process in KB), in the error format $4.
# Extra environment variables for PHP are given as arguments. Returns PHPStan's exit code.
run_phpstan() {
	local out=$1 err=$2 usage=$3 format=$4 debug=() unset=() var
	shift 4
	for var in "${AGENT_VARS[@]}"; do
		unset+=(-u "$var")
	done
	[ "$DEBUG" = 1 ] && debug=(--debug)
	php_settings
	(
		ulimit -s 262144
		cd "$APP" || exit 2
		env "${unset[@]}" PHPSTAN_RESTART=manual \
			"BENCH_TRACE_LIB=$TRACE_LIB" "BENCH_NETTE_LIB=$NETTE_LIB" "BENCH_SPAGHETTI_LIB=$SPAGHETTI_LIB" "$@" \
			/usr/bin/time -f '%e %U %S %M' -o "$usage" \
			"$PHP" "${PHP_SETTINGS[@]}" "$ROOT/vendor/phpstan/phpstan/phpstan.phar" analyse -c "$CONF" \
			--no-progress "--error-format=$format" --memory-limit=-1 --autoload-file="$ROOT/tools/autoload.php" \
			"${debug[@]}" > "$out" 2> "$err"
	)
}

# Exits when PHPStan did not finish an analysis (0 = no findings, 1 = findings).
check_exit() {
	if [ "$1" -gt 1 ]; then
		echo "PHPStan failed with exit code $1, see $2" >&2
		tail -n 20 "$2" >&2
		exit 1
	fi
}

# The findings of a raw-format output, one per line: a message spanning lines is joined with a literal \n. The analysed
# files --debug prints before the findings are dropped.
findings_of() {
	awk '
		/^[^:]*:[0-9?]+:/ { if (finding != "") print finding; finding = $0; next }
		finding != "" { finding = finding "\\n" $0 }
		END { if (finding != "") print finding }
	' "$1"
}

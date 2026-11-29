#!/usr/bin/env bash
# usage: tools/bench.sh <variant>...
#
# Runs each kind of run N times for every variant, interleaved (A, B, A, B, ...), and prints one line per run.
# Kinds: first = empty stores, cold = result cache deleted and stores kept, warm = everything kept.
# Environment (see also tools/lib.sh): N=3, KINDS="first cold warm" ("first cold" with DEBUG=1, where PHPStan never
# uses its result cache, so a warm run would be another cold one).
set -euo pipefail
# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"

if [ $# -eq 0 ]; then
	echo "usage: tools/bench.sh <variant>... (vendor or a library checkout)" >&2
	exit 2
fi

N=${N:-3}
if [ "$DEBUG" = 1 ]; then
	KINDS=${KINDS:-first cold}
	case " $KINDS " in
		*' warm '*) echo 'DEBUG=1 never uses the result cache: there is no warm run' >&2; exit 2 ;;
	esac
	MODE='1 process, --debug'
else
	KINDS=${KINDS:-first cold warm}
	MODE="$PROCESSES processes"
fi

VARIANTS=("$@")
for variant in "${VARIANTS[@]}"; do
	resolve_variant "$variant"
	echo "variant $VARIANT_NAME: phpstan-trace ${TRACE_LIB:-$ROOT/vendor/orisai/phpstan-trace}, phpstan-nette ${NETTE_LIB:-$ROOT/vendor/orisai/phpstan-nette}, phpstan-spaghetti ${SPAGHETTI_LIB:-$ROOT/vendor/orisai/phpstan-spaghetti}"
done

echo "application $APP, $MODE, $(nproc) CPUs, $PHP"
printf '%-6s %4s  %-24s %9s %9s %8s %8s %9s %6s\n' kind run variant 'wall s' 'user s' 'sys s' 'peak MB' findings load1
LOG_DIR=$APP/var/bench
mkdir -p "$LOG_DIR"
# shellcheck disable=SC2086
for kind in $KINDS; do
	for ((i = 1; i <= N; i++)); do
		for variant in "${VARIANTS[@]}"; do
			resolve_variant "$variant"
			write_config bench
			prepare_kind "$kind"
			log=$LOG_DIR/$VARIANT_ID-$kind-$i
			load=$(load1)
			rc=0
			run_phpstan "$log.out" "$log.err" "$log.usage" raw || rc=$?
			check_exit "$rc" "$log.err"
			read -r wall user sys rss < <(tail -n 1 "$log.usage")
			findings=$(findings_of "$log.out" | wc -l)
			printf '%-6s %4s  %-24s %9.2f %9.2f %8.2f %8d %9d %6s\n' "$kind" "$i" "$VARIANT_NAME" "$wall" "$user" "$sys" \
				$((rss / 1024)) "$findings" "$load"
		done
	done
done

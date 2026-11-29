#!/usr/bin/env bash
# usage: tools/profile/profile.sh [variant=vendor]
#
# One sampled run in a single process (--debug) and its attribution report. The whole report goes to
# var/profile/<variant id>-<kind>.txt, its tables by domain to stdout.
# Environment (see also tools/lib.sh): KIND=first (empty stores) or cold (stores kept; filled by an unsampled first run
# when there are none), SAMPLER_US=2000 (sampling interval in microseconds).
set -euo pipefail
# shellcheck source=tools/lib.sh
. "$(dirname "$0")/../lib.sh"

KIND=${KIND:-first}
SAMPLER_US=${SAMPLER_US:-2000}
DEBUG=1
resolve_variant "${1:-vendor}"
VARIANT_ID=profile-$VARIANT_ID
write_config profile "$ROOT/tools/profile/profile.neon"
OUT_DIR=$APP/var/profile
mkdir -p "$OUT_DIR"
log=$OUT_DIR/$VARIANT_ID-$KIND

if [ "$KIND" = cold ] && [ ! -d "$TMP_DIR" ]; then
	echo "no stores yet: an unsampled first run fills them"
	rc=0
	run_phpstan "$log.fill.out" "$log.fill.err" "$log.fill.usage" raw || rc=$?
	check_exit "$rc" "$log.fill.err"
fi

prepare_kind "$KIND"
rm -f "$log".smp.*.json
load=$(load1)
rc=0
run_phpstan "$log.out" "$log.err" "$log.usage" raw "SAMPLER_OUT=$log.smp" "SAMPLER_US=$SAMPLER_US" || rc=$?
check_exit "$rc" "$log.err"
read -r wall user sys rss < <(tail -n 1 "$log.usage")
{
	echo "variant $VARIANT_NAME: phpstan-trace ${TRACE_LIB:-$ROOT/vendor/orisai/phpstan-trace}, phpstan-nette ${NETTE_LIB:-$ROOT/vendor/orisai/phpstan-nette}, phpstan-spaghetti ${SPAGHETTI_LIB:-$ROOT/vendor/orisai/phpstan-spaghetti}"
	echo "application $APP, $KIND run, 1 process, --debug, sampled every $SAMPLER_US us"
	echo "wall $wall s, user $user s, sys $sys s, peak $((rss / 1024)) MB, $(findings_of "$log.out" | wc -l) findings, load1 $load before, $(load1) after"
	"$PHP" "$ROOT/tools/profile/report.php" "$log".smp.*.json
} > "$log.txt"
awk '/^== by trace domain/ { exit } { print }' "$log.txt"
echo
echo "full report: $log.txt"

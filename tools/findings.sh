#!/usr/bin/env bash
# usage: tools/findings.sh <variant> <output dir>
#
# Analyses the application from empty stores and writes its findings, sorted, one file per part (tools/findings.php),
# with paths relative to the application.
set -euo pipefail
# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"

if [ $# -ne 2 ]; then
	echo "usage: tools/findings.sh <variant> <output dir>" >&2
	exit 2
fi

resolve_variant "$1"
output=$2
VARIANT_ID=findings-$VARIANT_ID
write_config findings
prepare_kind first
log=$APP/var/findings-run
rc=0
run_phpstan "$log.out" "$log.err" "$log.usage" json || rc=$?
check_exit "$rc" "$log.err"
rm -rf "$output"
"$PHP" "$ROOT/tools/findings.php" "$log.out" "$APP" "$TMP_DIR" "$output"
echo "findings of $VARIANT_NAME written to $output"

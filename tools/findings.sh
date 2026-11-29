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
# Written aside first: a run that produced no findings output (a configuration error exits 1 like findings do) leaves
# the output directory as it was.
staging=$(mktemp -d "$APP/var/findings-staging.XXXXXX")
chmod 755 "$staging"
trap 'rm -rf "$staging"' EXIT
"$PHP" "$ROOT/tools/findings.php" "$log.out" "$APP" "$TMP_DIR" "$staging"
rm -rf "$output"
mkdir -p "$(dirname "$output")"
mv "$staging" "$output"
echo "findings of $VARIANT_NAME written to $output"

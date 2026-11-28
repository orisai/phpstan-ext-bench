#!/usr/bin/env bash
# usage: tools/ci/summary-diff.sh <title>
#
# Prints var/findings.diff (written by make check-findings) and appends it to the GitHub job summary.
set -euo pipefail

if [ $# -ne 1 ]; then
	echo "usage: tools/ci/summary-diff.sh <title>" >&2
	exit 2
fi

diff=var/findings.diff
if [ ! -s "$diff" ]; then
	echo "no findings diff: the run failed before comparing, see the log above"
	exit 0
fi

cat "$diff"
{
	echo "## $1"
	echo
	echo "$(grep -c '^[-+][^-+]' "$diff" || true) changed lines; the whole diff is in the artifact."
	echo
	echo '```diff'
	head -c 500000 "$diff"
	echo
	echo '```'
} >> "${GITHUB_STEP_SUMMARY:-/dev/stdout}"

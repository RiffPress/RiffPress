#!/usr/bin/env bash
# Starts wp-env for a workflow, up to three times. Starting builds images and downloads WordPress,
# and a request that fails once on the runner's network (a registry that resets the connection, a
# download that answers "618 jwt:expired") failed whole jobs that passed when re-run by hand. A
# start that fails three times fails the step, as one that fails for a reason of the repository's
# own does every time.
#
# Usage: bash .github/scripts/wp-env-start.sh [wp-env start arguments]
set -uo pipefail

TRIES=3
for (( attempt = 1; attempt <= TRIES; attempt++ )); do
	if npx wp-env start "$@"; then
		exit 0
	fi
	if (( attempt < TRIES )); then
		echo "::warning::wp-env start failed (attempt ${attempt} of ${TRIES}); trying again in $(( attempt * 20 )) seconds."
		npx wp-env stop >/dev/null 2>&1 || true
		sleep $(( attempt * 20 ))
	fi
done
echo "::error::wp-env start failed ${TRIES} times."
exit 1

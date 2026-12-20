#!/usr/bin/env bash
#
# Gives apt a mirror that answers, before a job installs system packages. A hosted runner reads
# Ubuntu's packages through the mirrors listed in /etc/apt/apt-mirrors.txt (Azure's, then
# archive.ubuntu.com and security.ubuntu.com). When a runner can't reach any of them, apt-get update
# fails for every one, and the install that follows waits on downloads that never start until the
# step times out. This asks each listed mirror for the release's index; if one answers, apt is left
# as it is. If none does and the fallback answers, the list becomes the fallback alone. apt checks
# every package's signature against Ubuntu's keys whichever mirror serves it.
#
# First it sets aside every source that isn't Ubuntu's. The runner's image lists a few of its
# vendors' repositories (packages.microsoft.com among them), these jobs install nothing from them,
# and apt-get update fails outright when one refuses: a 403 from Microsoft's once failed Playwright's
# install on main. Ubuntu's own source is the file that reads the mirror list.
#
#   apt-mirror.sh [fallback mirror]
#
# APT_SOURCES_DIR and APT_MIRRORS_LIST name other paths, for the test.
set -euo pipefail
SOURCES=${APT_SOURCES_DIR:-/etc/apt/sources.list.d}
LIST=${APT_MIRRORS_LIST:-/etc/apt/apt-mirrors.txt}
FALLBACK=${1:-https://mirrors.edge.kernel.org/ubuntu/}
# Ubuntu's source names the mirror list, or one of Ubuntu's own hosts.
ubuntus() {
	grep -Eq 'apt-mirrors\.txt|//([a-z0-9.-]+\.)?ubuntu\.com/' "$1"
}
if [[ -d "$SOURCES" ]]; then
	others=()
	kept=0
	for file in "$SOURCES"/*.list "$SOURCES"/*.sources; do
		[[ -f "$file" ]] || continue
		if ubuntus "$file"; then
			kept=$((kept + 1))
		else
			others+=("$file")
		fi
	done
	# An image that lists Ubuntu some way this doesn't recognise keeps every source it has.
	if [[ $kept -eq 0 && ${#others[@]} -gt 0 ]]; then
		echo "::warning::No source in $SOURCES reads as Ubuntu's; none is set aside."
		others=()
	fi
	for file in "${others[@]+"${others[@]}"}"; do
		echo "$(basename "$file") is not Ubuntu's; set aside for this job."
		if [[ -w "$SOURCES" ]]; then
			mv "$file" "$file.disabled"
		else
			sudo mv "$file" "$file.disabled"
		fi
	done
fi
if [[ ! -f "$LIST" ]]; then
	echo "No $LIST on this runner; apt is left as it is."
	exit 0
fi
# shellcheck source=/dev/null
SUITE=$(. /etc/os-release && echo "$VERSION_CODENAME")
answers() {
	curl -fsSL --max-time 15 -o /dev/null "${1%/}/dists/$SUITE/InRelease"
}
while read -r url _; do
	[[ -n "$url" ]] || continue
	if answers "$url"; then
		echo "$url answers; apt is left as it is."
		exit 0
	fi
	echo "$url does not answer."
done < "$LIST"
if ! answers "$FALLBACK"; then
	echo "::warning::No Ubuntu mirror answers, and neither does $FALLBACK; apt is left as it is."
	exit 0
fi
echo "::notice::No listed Ubuntu mirror answers; apt reads from $FALLBACK for this job."
printf '%s\tpriority:1\n' "$FALLBACK" | sudo tee "$LIST" > /dev/null

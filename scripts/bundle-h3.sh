#!/usr/bin/env bash
set -euo pipefail

version="${1:?usage: scripts/bundle-h3.sh <h3 version, e.g. 4.6.0>}"
root="$(cd "$(dirname "$0")/.." && pwd)"
work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT

curl -fsSL "https://github.com/uber/h3/archive/refs/tags/v${version}.tar.gz" | tar -xz -C "$work"
src="$work/h3-${version}"

IFS=. read -r major minor patch <<< "$version"

rm -rf "$root/h3lib"
mkdir -p "$root/h3lib/lib" "$root/h3lib/include/h3"
cp "$src"/src/h3lib/lib/*.c "$root/h3lib/lib/"
find "$src/src/h3lib/include" -name '*.h' -exec cp {} "$root/h3lib/include/" \;
sed -e "s/@H3_VERSION_MAJOR@/${major}/" -e "s/@H3_VERSION_MINOR@/${minor}/" -e "s/@H3_VERSION_PATCH@/${patch}/" \
  "$src/src/h3lib/include/h3api.h.in" > "$root/h3lib/include/h3/h3api.h"
cp "$src/LICENSE" "$root/h3lib/LICENSE"
echo "$version" > "$root/h3lib/VERSION"

echo "Bundled H3 $version into h3lib/ ($(ls "$root/h3lib/lib" | wc -l | tr -d ' ') sources)"

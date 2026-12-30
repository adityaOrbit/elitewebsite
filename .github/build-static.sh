#!/usr/bin/env bash
# Renders every PHP page to plain HTML for the GitHub Pages preview.
# Usage: .github/build-static.sh <output folder>
set -euo pipefail
out=$1
mkdir -p "$out"
cp -r assets robots.txt tipuesearch.css "$out"/
find . -maxdepth 1 -name '*.pdf' -exec cp {} "$out"/ \;
count=0
for page in *.php; do
  [ "$page" = router.php ] && continue
  php -d display_errors=stderr -d error_reporting=-1 "$page" > "$out/${page%.php}.html"
  grep -q '</html>' "$out/${page%.php}.html" || { echo "Incomplete page: $page" >&2; exit 1; }
  count=$((count + 1))
done
touch "$out/.nojekyll"
echo "Built $count pages"

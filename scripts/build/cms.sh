#!/usr/bin/env bash
set -euo pipefail

repo="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
target="${1:-$repo/dist}"
mkdir -p "$target"
target="$(cd "$target" && pwd)"
stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

version="$(cat "$repo/VERSION")"
package="$stage/Avenzia-Socials"
mkdir -p "$package"

for path in app bootstrap config database public resources routes storage artisan composer.json composer.lock .env.example; do
    cp -R "$repo/apps/cms/$path" "$package/"
done

find "$package/bootstrap/cache" "$package/storage" -type f ! -name '.gitignore' -delete
rm -f "$package/public/downloads/Avenzia-iOS.ipa"
find "$package" -name '*.sqlite' -type f -delete
cp "$repo/scripts/install/bootstrap.php" "$package/prepare-install.php"
cp "$repo/docs/HOSTING.md" "$package/INSTALLATION.md"
cp "$repo/VERSION" "$package/VERSION"
node --check "$package/public/studio/app.js"
node --check "$package/public/studio/api.js"
node --check "$package/public/studio/ios-install.js"
(cd "$package" && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader &&
    composer check-platform-reqs --no-dev)
archive="$target/Avenzia-CMS-$version.zip"
(cd "$stage" && zip -q -r "$stage/cms.zip" Avenzia-Socials)
unzip -tq "$stage/cms.zip"
mv "$stage/cms.zip" "$archive"
(cd "$target" && sha256sum "$(basename "$archive")" > "$(basename "$archive").sha256")

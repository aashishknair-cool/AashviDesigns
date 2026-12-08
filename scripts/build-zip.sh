#!/usr/bin/env sh
# Builds the installable theme zip: dist/aashvi-designs-child-theme-<version>.zip
set -e
cd "$(dirname "$0")/.."
VERSION=$(sed -n 's/^Version: *//p' aashvi-designs/style.css)
mkdir -p dist
rm -f "dist/aashvi-designs-child-theme-v$VERSION.zip"
zip -qr -X "dist/aashvi-designs-child-theme-v$VERSION.zip" aashvi-designs
echo "Built dist/aashvi-designs-child-theme-v$VERSION.zip"

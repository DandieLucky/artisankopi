#!/bin/sh
set -eu
out="${1:-dist-pages}"
mkdir -p "$out/css" "$out/images/products" "$out/menu"
cp storefront/* "$out/"
cp public/css/*.css "$out/css/"
cp public/images/products/*.jpg "$out/images/products/"
touch "$out/.nojekyll"
# Printed QR codes use /menu?table=...; keep the token through navigation.
printf '%s\n' '<!doctype html><html lang="id"><meta charset="utf-8"><title>Menu Artisan Kopi</title><a href="../">Buka menu</a><script>location.replace("../"+location.search+location.hash)</script></html>' > "$out/menu/index.html"

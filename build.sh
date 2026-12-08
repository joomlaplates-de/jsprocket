#!/usr/bin/env bash
# JSprocket – builds the extension ZIPs and the packages.
#
#   ./build.sh            → JSprocket (free):  dist/pkg_jsprocket-<version>.zip      (component, module, content plugin)
#   ./build.sh <name> …   → only these extensions, e.g. ./build.sh com_jsprocket mod_jsprocket
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
SRC="$ROOT/src"
DIST="$ROOT/dist"
FREE=(com_jsprocket mod_jsprocket plg_content_jsprocket)
# Download addresses written into the update XMLs (dist/updates/). Adjust to the shop before the release.
DOWNLOAD_FREE="https://www.joomlaplates.org/downloads/jsprocket"

mkdir -p "$DIST"

build_one() {
  local name="$1"
  if [[ ! -d "$SRC/$name" ]]; then
    echo "  – $name missing, skipped"
    return 1
  fi
  rm -f "$DIST/$name.zip"
  (cd "$SRC/$name" && zip -qr -X "$DIST/$name.zip" . -x '*.DS_Store' -x '*~')
  echo "  ✔ dist/$name.zip"
}

# build_package <package folder> <extension> …
build_package() {
  local pkg="$1"; shift
  local name
  for name in "$@"; do build_one "$name" || { echo "Package $pkg not built."; return 1; }; done

  local version tmp
  version="$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$SRC/$pkg/$pkg.xml" | head -1)"
  tmp="$(mktemp -d)"
  cp -r "$SRC/$pkg/." "$tmp/"
  mkdir -p "$tmp/packages"
  for name in "$@"; do cp "$DIST/$name.zip" "$tmp/packages/"; done
  rm -f "$DIST/$pkg-$version.zip"
  (cd "$tmp" && zip -qr -X "$DIST/$pkg-$version.zip" .)
  rm -rf "$tmp"
  echo "  ✔ dist/$pkg-$version.zip"
  if [[ "$pkg" == "pkg_jsprocket" ]]; then
    # Upload this stable filename with every public release; keep the versioned archive too.
    cp "$DIST/$pkg-$version.zip" "$DIST/$pkg.zip"
    echo "  ✔ dist/$pkg.zip (stable public download filename)"
  fi
  write_update_xml "$pkg" "$version"
}

# Update XML for the Joomla update system: dist/updates/<pkg>.xml (upload it to the address in the manifest)
write_update_xml() {
  local pkg="$1" version="$2" name base sha
  if [[ "$pkg" == *_pro ]]; then name="JSprocket Pro"; base="$DOWNLOAD_PRO"; else name="JSprocket"; base="$DOWNLOAD_FREE"; fi
  sha="$(sha512sum "$DIST/$pkg-$version.zip" | cut -d' ' -f1)"
  mkdir -p "$DIST/updates"
  cat > "$DIST/updates/$pkg.xml" <<XML
<?xml version="1.0" encoding="utf-8"?>
<updates>
    <update>
        <name>$name</name>
        <description>$name $version</description>
        <element>$pkg</element>
        <type>package</type>
        <version>$version</version>
        <infourl title="JSprocket">https://www.joomlaplates.com</infourl>
        <downloads>
            <downloadurl type="full" format="zip">$base/$pkg-$version.zip</downloadurl>
        </downloads>
        <sha512>$sha</sha512>
        <tags>
            <tag>stable</tag>
        </tags>
        <maintainer>JoomlaPlates</maintainer>
        <maintainerurl>https://www.joomlaplates.com</maintainerurl>
        <targetplatform name="joomla" version="(5|6)\..*" />
        <php_minimum>8.2</php_minimum>
    </update>
</updates>
XML
  echo "  ✔ dist/updates/$pkg.xml"
}

case "${1:-free}" in
  free) build_package pkg_jsprocket "${FREE[@]}" ;;
  *)    for name in "$@"; do build_one "$name"; done ;;
esac

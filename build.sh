#!/bin/sh
# Build dist/ybox-theme.zip and update info.json with its SHA-256.
set -e
cd "$(dirname "$0")"
VER=$(grep -m1 "^Version:" ybox/style.css | awk '{print $NF}')
mkdir -p dist && rm -f dist/ybox-theme.zip
TZ=UTC find ybox -exec touch -d '2026-01-01 00:00:00' {} +
find ybox -type f | sort | zip -X -q -9 dist/ybox-theme.zip -@
SHA=$(sha256sum dist/ybox-theme.zip | cut -d' ' -f1)
python3 - "$VER" "$SHA" <<'PY'
import json,sys,datetime
v,sha=sys.argv[1],sys.argv[2]
try: d=json.load(open('info.json'))
except Exception: d={}
d.update({"name":"yBox","version":v,"download_url":"https://raw.githubusercontent.com/claude-ybox/ybox-theme/main/dist/ybox-theme.zip","sha256":sha,"requires":"6.0","requires_php":"7.4","released":datetime.date.today().isoformat()})
d.setdefault("changelog","")
json.dump(d,open('info.json','w'),indent=2); open('info.json','a').write("\n")
PY
echo "$VER $SHA"

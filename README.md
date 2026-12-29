# yBox theme

Custom WordPress theme for ybox.co.za (replaces Avada).

## Updates

The theme reads `info.json` from this repository once a day. When `version` is higher than the installed version, WordPress shows the update and installs it automatically, after checking the download against `sha256`.

To release: change files in `ybox/`, raise `Version:` in `ybox/style.css` and `YBOX_VERSION` in `ybox/functions.php`, run `./build.sh`, commit and push to `main`.

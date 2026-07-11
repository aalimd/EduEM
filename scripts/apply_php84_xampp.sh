#!/usr/bin/env bash
# Apply EduBasic → PHP 8.4 FPM directory block in XAMPP httpd-xampp.conf
# Requires sudo. Prefer .htaccess routing if you cannot use sudo.
set -euo pipefail

CONF="/Applications/XAMPP/xamppfiles/etc/extra/httpd-xampp.conf"
MARKER="EduBasic PHP 8.4 FPM"
SOCK="/Users/aalimd/.config/valet/valet84.sock"
DIR="/Applications/XAMPP/xamppfiles/htdocs/EduBasic"

if [[ ! -f "$CONF" ]]; then
  echo "Config not found: $CONF" >&2
  exit 1
fi

if [[ ! -S "$SOCK" ]]; then
  echo "Warning: PHP-FPM socket missing: $SOCK" >&2
  echo "Start Valet or: brew services start php@8.4" >&2
fi

if grep -q "$MARKER" "$CONF" 2>/dev/null; then
  echo "Already configured ($MARKER)."
  exit 0
fi

BLOCK=$(cat <<EOF

# ${MARKER} (added by scripts/apply_php84_xampp.sh)
<Directory "${DIR}">
    AllowOverride All
    Require all granted
    <IfModule mod_proxy_fcgi.c>
        <FilesMatch "\\.php\$">
            SetHandler "proxy:unix:${SOCK}|fcgi://localhost/"
        </FilesMatch>
    </IfModule>
</Directory>
EOF
)

echo "Will append EduBasic PHP 8.4 block to:"
echo "  $CONF"
echo "$BLOCK"
echo
read -r -p "Apply with sudo and reload Apache? [y/N] " ans
if [[ "${ans:-}" != "y" && "${ans:-}" != "Y" ]]; then
  echo "Aborted."
  exit 1
fi

BACKUP="${CONF}.bak.edubasic-$(date +%Y%m%d%H%M%S)"
sudo cp "$CONF" "$BACKUP"
echo "Backup: $BACKUP"
echo "$BLOCK" | sudo tee -a "$CONF" >/dev/null

if sudo /Applications/XAMPP/xamppfiles/bin/httpd -t; then
  sudo /Applications/XAMPP/xamppfiles/bin/httpd -k graceful || sudo /Applications/XAMPP/xamppfiles/bin/httpd -k restart
  echo "Done. Verify: curl -sS http://localhost/EduBasic/api/health | head"
else
  echo "Apache config test failed; restoring backup." >&2
  sudo cp "$BACKUP" "$CONF"
  exit 1
fi

#!/usr/bin/env bash
# Fresh dev install: admin/admin, Arabic site language, ncpd theme active,
# default content and plugins removed. Dev only.
set -euo pipefail
cd "$(dirname "$0")/.."

python3 scripts/build-mo.py   # theme translations (languages/*.tsv -> .mo)

wp() { docker compose run --rm -T cli wp "$@"; }

docker compose up -d db wordpress

echo "Waiting for WordPress files..."
until docker compose exec -T wordpress test -f /var/www/html/wp-config.php; do sleep 2; done

if ! wp core is-installed 2>/dev/null; then
  wp core install \
    --url="http://localhost" \
    --title="المجلس القومي للأشخاص ذوي الإعاقة" \
    --admin_user=admin --admin_password=admin \
    --admin_email=admin@example.com --skip-email
fi

wp language core install ar --activate
wp option update blogdescription ""
wp option update timezone_string "Africa/Cairo"
wp rewrite structure '/%postname%/' --hard

# Remove defaults (sample content, bundled plugins, unused themes).
wp post delete 1 2 3 --force 2>/dev/null || true
wp comment delete 1 --force 2>/dev/null || true
wp plugin delete akismet hello 2>/dev/null || true

wp theme activate ncpd

# AR/EN: Polylang, Arabic at /, English at /en/.
wp language core install en_US
wp plugin install polylang --activate
wp eval-file /scripts/setup-languages.php
wp site switch-language ar

wp eval-file /scripts/seed-pages.php
wp rewrite flush
for t in $(wp theme list --status=inactive --field=name); do wp theme delete "$t"; done

echo "Done: http://localhost  (admin / admin)"

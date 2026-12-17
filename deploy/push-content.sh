#!/bin/sh
# One-time copy of the site CONTENT from the local development stack to production:
# projects, case studies, references, FAQs, media library records, settings + their files
# (storage/app/public, storage/app/private).
#
# NOT copied: users (MFA secrets are encrypted with the local APP_KEY), roles/permissions,
# contact messages, sessions, cache, queues, logs. Create the admin on the server with app:create-admin.
#
# It REPLACES the content on production. Once you edit content in the production admin, production is
# the source of truth — do not run this again.
#
# Usage (from the repository root, dev stack running — `make up`):
#   deploy/push-content.sh deploy@<server-ip>
#   deploy/push-content.sh --yes deploy@<server-ip>    # skip the confirmation
set -eu

yes=0
if [ "${1:-}" = "--yes" ]; then
    yes=1
    shift
fi

target=${1:?usage: deploy/push-content.sh [--yes] deploy@<server>}
remote_dir=${REMOTE_DIR:-/srv/portfolio}
ssh_cmd=${SSH_CMD:-ssh}

tables='projects case_studies references faqs media settings'
quoted=$(for t in $tables; do printf '"%s",' "$t"; done | sed 's/,$//')

if [ "$yes" -ne 1 ]; then
    echo "This REPLACES the content on ${target}:"
    echo "  tables: ${tables}"
    echo "  files:  storage/app/public, storage/app/private"
    printf 'Type "replace" to continue: '
    read -r answer
    [ "$answer" = "replace" ] || { echo 'Aborted.'; exit 1; }
fi

dump=$(mktemp)
trap 'rm -f "$dump"' EXIT

echo '→ Dumping local content'
{
    echo 'BEGIN;'
    echo "TRUNCATE ${quoted} RESTART IDENTITY;"
    # shellcheck disable=SC2046
    docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" "$@"' -- \
        --data-only --no-owner --no-privileges --disable-triggers \
        $(for t in $tables; do printf -- '--table=public."%s" ' "$t"; done)
    for t in $tables; do
        echo "SELECT setval(pg_get_serial_sequence('public.\"${t}\"', 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM public.\"${t}\";"
    done
    echo 'COMMIT;'
} > "$dump"

echo '→ Restoring on production'
$ssh_cmd "$target" "cd '${remote_dir}' && docker compose -f compose.prod.yaml exec -T db \
    sh -c 'psql -q -v ON_ERROR_STOP=1 -U \"\$POSTGRES_USER\" -d \"\$POSTGRES_DB\"'" < "$dump"

echo '→ Copying files'
# sudo on the server: storage/ belongs to the app user (UID 1000), not necessarily to the SSH user.
# Files are handed to the app user with fixed modes, nothing but regular files, dirs and symlinks is copied.
for dir in public private; do
    if [ "$dir" = public ]; then modes='D755,F644'; else modes='D700,F600'; fi
    rsync -a --delete --exclude 'livewire-tmp/' -e "$ssh_cmd" --rsync-path='sudo rsync' \
        --no-devices --no-specials --chown=1000:1000 --chmod="$modes" \
        "storage/app/${dir}/" "${target}:${remote_dir}/storage/${dir}/"
done

echo '→ Clearing caches'
$ssh_cmd "$target" "cd '${remote_dir}' && docker compose -f compose.prod.yaml exec -T app php artisan cache:clear"

echo 'Done.'

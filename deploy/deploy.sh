#!/bin/sh
# Deploys an image tag on the server: deploy.sh <tag>
# Called by GitHub Actions over SSH; run it by hand with an older tag to roll back.
set -eu

tag=${1:?usage: deploy.sh <image-tag>}
cd "$(dirname "$0")"

# Remember the tag, so restarts and manual `docker compose` commands use the deployed images.
if grep -q '^IMAGE_TAG=' .env; then
    sed -i "s/^IMAGE_TAG=.*/IMAGE_TAG=${tag}/" .env
else
    echo "IMAGE_TAG=${tag}" >> .env
fi

storage=$(sed -n 's/^STORAGE_PATH=//p' .env)
mkdir -p "${storage:-/srv/portfolio/storage}/public"

dc="docker compose -f compose.prod.yaml"

$dc pull --quiet
$dc run --rm app php artisan migrate --force
$dc up -d --remove-orphans
docker image prune -f > /dev/null

echo "Deployed ${tag}"

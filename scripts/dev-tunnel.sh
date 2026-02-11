#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8000}"
SUBDOMAIN="${LT_SUBDOMAIN:-}"

npm run build

TUNNEL_CMD="node scripts/localtunnel.mjs ${PORT}"
if [ -n "$SUBDOMAIN" ]; then
  TUNNEL_CMD="${TUNNEL_CMD} ${SUBDOMAIN}"
fi

exec npx concurrently -k \
  "php artisan serve --host=0.0.0.0 --port=${PORT}" \
  "${TUNNEL_CMD}"

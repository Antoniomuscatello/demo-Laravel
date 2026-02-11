#!/usr/bin/env bash
set -euo pipefail

PORT="${1:-8000}"
IFACE="${2:-en0}"

IP=""
if command -v ipconfig >/dev/null 2>&1; then
  IP="$(ipconfig getifaddr "$IFACE" 2>/dev/null || true)"
  if [ -z "$IP" ] && [ "$IFACE" != "en1" ]; then
    IP="$(ipconfig getifaddr en1 2>/dev/null || true)"
  fi
fi

if [ -z "$IP" ] && command -v ifconfig >/dev/null 2>&1; then
  IP="$(ifconfig 2>/dev/null | awk '/inet / && $2 != "127.0.0.1" { print $2; exit }')"
fi

if [ -z "$IP" ]; then
  echo "Impossibile determinare l'indirizzo IP della LAN." >&2
  echo "Suggerimento: passa l'interfaccia di rete (es. en0/en1) o l'IP manualmente." >&2
  exit 1
fi

APP_URL="http://${IP}:${PORT}"
VITE_DEV_SERVER_HOST="${IP}"
VITE_DEV_SERVER_PORT="${VITE_DEV_SERVER_PORT:-5173}"

upsert_env() {
  local key="$1"
  local value="$2"

  if [ -f ".env" ]; then
    if grep -q "^${key}=" .env; then
      perl -pi -e "s|^${key}=.*|${key}=${value}|" .env
    else
      printf '\n%s=%s\n' "$key" "$value" >> .env
    fi
  else
    printf '%s=%s\n' "$key" "$value" > .env
  fi
}

upsert_env "APP_URL" "${APP_URL}"
upsert_env "VITE_DEV_SERVER_HOST" "${VITE_DEV_SERVER_HOST}"
upsert_env "VITE_DEV_SERVER_PORT" "${VITE_DEV_SERVER_PORT}"

echo "APP_URL impostato a ${APP_URL}"
echo "VITE_DEV_SERVER_HOST impostato a ${VITE_DEV_SERVER_HOST}"
echo "VITE_DEV_SERVER_PORT impostato a ${VITE_DEV_SERVER_PORT}"

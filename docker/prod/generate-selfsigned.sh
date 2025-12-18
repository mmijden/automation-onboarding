#!/usr/bin/env bash
set -euo pipefail

# Generate a self-signed certificate for onboardingsapp.local (incl. localhost) with SANs and write it to docker/caddy/certs.
# Usage: FORCE=1 DAYS=365 bash docker/prod/generate-selfsigned.sh

CERT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../caddy/certs" && pwd)"
CRT="$CERT_DIR/localhost.crt"
KEY="$CERT_DIR/localhost.key"
DAYS="${DAYS:-365}"
FORCE="${FORCE:-0}"

mkdir -p "$CERT_DIR"

if [[ -f "$CRT" && -f "$KEY" && "$FORCE" != "1" ]]; then
  echo "Certificate already exists at $CRT"
  echo "Set FORCE=1 to overwrite, or adjust DAYS=<n> to change validity."
  exit 0
fi

SAN_ENTRIES="DNS:onboardingsapp.local,DNS:localhost,IP:127.0.0.1,IP:::1,IP:100.124.122.5"

openssl req -x509 -newkey rsa:2048 -nodes \
  -keyout "$KEY" -out "$CRT" \
  -days "$DAYS" \
  -subj "/CN=onboardingsapp.local" \
  -addext "subjectAltName=${SAN_ENTRIES}"

echo "Generated self-signed cert:"
ls -l "$CRT" "$KEY"

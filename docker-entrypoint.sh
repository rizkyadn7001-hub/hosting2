#!/bin/bash
set -e

# Create cert directory
mkdir -p /etc/ssl/certs

# If DB_CA_PEM env variable exists (base64), decode it
if [ ! -z "$DB_CA_PEM" ]; then
  echo "$DB_CA_PEM" | base64 -d > /etc/ssl/certs/aiven-ca.pem
  echo "Created /etc/ssl/certs/aiven-ca.pem"
else
  echo "WARNING: DB_CA_PEM not set. SSL may fail."
fi

exec "$@"

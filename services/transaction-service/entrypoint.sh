#!/usr/bin/env sh
set -e

cat > /app/.env <<EOF
APP_NAME=transaction-service
APP_ENV=${APP_ENV:-local}
APP_KEY=${APP_KEY:-base64:gj1OfIGpSgcGew27kSvjFjSG2kc52Ie0frJ02Rdb8jI=}
APP_DEBUG=${APP_DEBUG:-true}
APP_URL=http://localhost:8000

DB_CONNECTION=mongodb
MONGO_URI=${MONGO_URI}
MONGO_DB=${MONGO_DB}

KAFKA_BROKER=${KAFKA_BROKER}
JWT_SECRET=${JWT_SECRET}
LOG_CHANNEL=stderr
EOF

i=0
until php -r "new MongoDB\Driver\Manager(getenv('MONGO_URI'));" 2>/dev/null; do
  i=$((i+1))
  if [ $i -gt 30 ]; then echo "mongo not ready, continuing"; break; fi
  sleep 1
done

exec "$@"

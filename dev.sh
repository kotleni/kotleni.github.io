#!/bin/sh
set -eu
cd "$(dirname "$0")"
chmod -R a+w posts content
docker build -t kotleni-web .
echo "http://localhost:8000 (password: ${ADMIN_PASSWORD:-test-password})"
exec docker run --rm -p 8000:80 -e ADMIN_PASSWORD="${ADMIN_PASSWORD:-test-password}" -e ADMIN_JWT_SECRET="${ADMIN_JWT_SECRET:-test-secret}" -v "$PWD/posts:/var/www/html/posts:z" -v "$PWD/content:/var/www/html/content:z" -v kotleni-data:/var/www/html/data kotleni-web

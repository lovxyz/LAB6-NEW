#!/bin/sh
set -e

cd /var/www/html

if [ -z "${DB_HOST:-}" ] || [ -z "${DB_PORT:-}" ] || [ -z "${DB_NAME:-}" ] || [ -z "${DB_USER:-}" ] || [ -z "${DB_PASSWORD:-}" ]; then
  echo "Missing database environment variables. Required: DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD."
  exit 1
fi

if [ -z "${JWT_SECRET:-}" ] || [ -z "${REFRESH_TOKEN_KEY:-}" ] || [ -z "${DEMO_ADMIN_PASSWORD:-}" ]; then
  echo "Missing API environment variables. Required: JWT_SECRET, REFRESH_TOKEN_KEY, DEMO_ADMIN_PASSWORD."
  exit 1
fi

echo "Database target: ${DB_HOST}:${DB_PORT}/${DB_NAME} (driver=${DB_DRIVER:-mysql}, user=${DB_USER})"

if ! php -r '$charset=getenv("DB_CHARSET") ?: "utf8mb4"; $dsn="mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_NAME").";charset=".$charset; $pdo=new PDO($dsn,getenv("DB_USER"),getenv("DB_PASSWORD"),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); echo "Database connection successful.\n";'; then
  echo "Database connection failed. Check host, port, database name, user, password, and network access."
  exit 1
fi

attempt=1
while [ "$attempt" -le 12 ]; do
  if php lava migration run; then
    echo "Database migrations completed successfully."
    exec apache2-foreground
  fi

  echo "Database migration attempt $attempt failed; retrying in 5 seconds..."
  attempt=$((attempt + 1))
  sleep 5
done

echo "Database migrations failed after 12 attempts."
exit 1

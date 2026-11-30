#!/bin/sh
set -e

cd /var/www/html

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

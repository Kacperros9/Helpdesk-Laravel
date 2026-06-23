#!/bin/sh
set -e

cd /var/www/html

# .env zyje tylko w kontenerze (nie jest montowany z hosta), zeby Docker
# nigdy nie nadpisal prawdziwego, lokalnego .env developera.
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Niezaleznie od tego, co jest w .env.example, baza w Dockerze zawsze
# stoi w osobnym kontenerze "db" - wymuszamy te wartosci tutaj.
sed -i \
    -e "s|^DB_CONNECTION=.*|DB_CONNECTION=pgsql|" \
    -e "s|^DB_HOST=.*|DB_HOST=db|" \
    -e "s|^DB_PORT=.*|DB_PORT=5432|" \
    -e "s|^DB_DATABASE=.*|DB_DATABASE=helpdesk|" \
    -e "s|^DB_USERNAME=.*|DB_USERNAME=postgres|" \
    -e "s|^DB_PASSWORD=.*|DB_PASSWORD=postgres|" \
    -e "s|^DB_SCHEMA=.*|DB_SCHEMA=public|" \
    .env

if ! grep -q "^APP_KEY=base64" .env; then
    php artisan key:generate --force
fi

until php artisan migrate --force; do
    echo "Czekam na baze danych..."
    sleep 2
done

php artisan storage:link 2>/dev/null || true

if [ ! -f storage/app/.seeded ]; then
    php artisan db:seed --force
    touch storage/app/.seeded
fi

exec php artisan serve --host=0.0.0.0 --port=8000

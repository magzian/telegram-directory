# Exotic Telegram Directory

Country-first Telegram discovery for reviewed Exotic-owned and approved partner channels.

## Local start

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run dev
php artisan serve
```

The seed data is intentionally fictional and is only a UI/test fixture. Replace it through a verified Socials import before any public deployment.

## Checks

```bash
php artisan test
npm run build
```

## Docker

Docker Compose runs the application behind Nginx with PostgreSQL, Redis, a queue worker and the Laravel scheduler. It builds Vue assets into the application image; no Node container is required at runtime.

```bash
cp .env.docker.example .env.docker
# Set a strong DB_PASSWORD and generate a unique Laravel key:
docker compose run --rm app php artisan key:generate --show
# Paste the returned value into APP_KEY in .env.docker
docker compose up -d --build
docker compose run --rm app php artisan migrate --seed --force
```

Open `http://localhost:8080`. Use `docker compose logs -f app queue scheduler` to inspect service logs. Do not commit `.env.docker`; it contains deployment secrets.

Read [architecture.md](docs/architecture.md) for context boundaries, data rules and delivery order, and [mvp-traceability.md](docs/mvp-traceability.md) for requirement coverage.
For the GitHub Actions and VPS deployment setup, read [vps-deployment.md](docs/vps-deployment.md).


How to give a user a role 

The email used in signing in is demodev@exotic.com
To assign with social role - 
docker compose exec app php artisan directory:grant-role demodev@exotic.com socials

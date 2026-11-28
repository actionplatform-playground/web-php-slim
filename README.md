# web-php-slim

## Run

```bash
composer install
php -S localhost:8000 -t public        # http://localhost:8000/health
```

`PORT` overrides the listen port in the Docker image (default `8000`) — the platform sets it when it runs the app. `DATABASE_PATH` points at the SQLite file (default `var/app.sqlite`).

## Test / lint

```bash
composer test         # phpunit
composer lint         # phpcs, PSR-12
composer analyse      # phpstan, level 8
composer format       # phpcbf, writes
```

## Docker

```bash
docker build -t web-php-slim .
docker run --rm -p 8000:8000 web-php-slim
```

The image is multi-stage and runs as a non-root user.

## API

| Route | Answers |
|---|---|
| `GET /health` | `{"status": "ok", "version": "…"}` |
| `GET /api/v1/items` | every item |
| `POST /api/v1/items` | creates one from `{"name": "…"}`; `201`, `422` on a bad name, `400` on bad JSON |
| `GET /api/v1/items/{id}` | one item or `404` |

Errors are always JSON.

## Layout

```
public/index.php          entrypoint: database path, Application::create, run
src/
├── Application.php       the Slim app and every route; VERSION
├── Database.php          PDO connection and schema
├── Controllers/          HTTP: parse the request, call a service, write the response
├── Services/             business rules; never touch PSR-7; throw errors controllers translate
└── Repositories/         SQL
tests/ApiTest.php         the HTTP contract through the app
.code_quality/            phpcs.xml (PSR-12), phpstan.neon
```

Request → route → controller → service → repository → response. A controller holds no rules; a service holds no HTTP.

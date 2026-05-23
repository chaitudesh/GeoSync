# Location API (Laravel + JSON:API)

Laravel 10 API for countries / states / cities using `laravel-json-api/laravel` and Sanctum.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your DB credentials in `.env`, create the database, then:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Auth (plain JSON)

| Method | URL |
|--------|-----|
| POST | `/api/register` |
| POST | `/api/login` |
| POST | `/api/logout` (needs Bearer token) |

Register body:

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

Login body:

```json
{
  "email": "john@example.com",
  "password": "password"
}
```

Responses look like:

```json
{
  "message": "User registered successfully",
  "token": "1|..."
}
```

## JSON:API resources

Base path: `/api/v1`

Use these headers on every JSON:API request:

```
Accept: application/vnd.api+json
Content-Type: application/vnd.api+json
```

Writes (`POST`, `PATCH`, `DELETE`) also need `Authorization: Bearer {token}`.

| Resource | URL |
|----------|-----|
| countries | `/api/v1/countries` |
| states | `/api/v1/states` |
| cities | `/api/v1/cities` |

Relationship routes:

- `GET /api/v1/countries/{id}/states`
- `GET /api/v1/states/{id}/cities`

### Examples

List with includes, pagination, filter, sort:

```
GET /api/v1/countries?include=states.cities&page[number]=1&page[size]=10&filter[id]=1&sort=name
```

Filter states by country:

```
GET /api/v1/states?filter[country]=1
```

Filter cities by state:

```
GET /api/v1/cities?filter[state]=1
```

Create country:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/countries \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/vnd.api+json" \
  -H "Content-Type: application/vnd.api+json" \
  -d "{\"data\":{\"type\":\"countries\",\"attributes\":{\"name\":\"Canada\"}}}"
```

Create state (link to country):

```bash
curl -X POST http://127.0.0.1:8000/api/v1/states \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/vnd.api+json" \
  -H "Content-Type: application/vnd.api+json" \
  -d "{\"data\":{\"type\":\"states\",\"attributes\":{\"name\":\"Florida\"},\"relationships\":{\"country\":{\"data\":{\"type\":\"countries\",\"id\":\"1\"}}}}}"
```

## Notes

- CRUD goes through `JsonApiController` — no custom resource controllers.
- GET is public; mutations need a Sanctum token.
- Package on Packagist: `laravel-json-api/laravel` (v3 for Laravel 10).

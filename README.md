# JaLeApps API

REST API на Laravel 13 + Sanctum. Email хранится в зашифрованном виде (AES + HMAC).

## Требования

- PHP >= 8.4
- Composer

## Быстрый старт

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Ссылка на документацию [postman](https://web.postman.co/workspace/My-Workspace~d055e989-538c-41a1-8141-0a786efe8c06/collection/17294106-ccffaf33-96dc-4c72-b67b-d73995671c01?action=share&source=copy-link&creator=17294106)

## Эндпоинты

| Метод | URL | Описание                                                  | Auth |
|-------|-----|-----------------------------------------------------------|------|
| POST | `/api/registration` | Регистрация                                               | — |
| POST | `/api/login` | Авторизация(не входит в задание, но добавил для удобства) | — |
| GET | `/api/profile` | Профиль пользователя                                      | Bearer token |

### POST /api/registration

```json
{
    "email": "user@example.com",
    "password": "secret123",
    "gender": "male"
}
```


### POST /api/login

```json
{
    "email": "user@example.com",
    "password": "secret123"
}
```

Ответ обоих методов:

```json
{
    "token": "1|abc123..."
}
```

### GET /api/profile

Заголовок: `Authorization: Bearer <token>`

```json
{
    "email": "us***r@example.com",
    "is_male": true
}
```

## Swagger UI

```bash
php artisan l5-swagger:generate
```

[Открыть](http://localhost:8000/api/documentation)


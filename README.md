# Laravel Auth API

A RESTful API built with **Laravel 13** and **Sanctum** that includes user authentication, email verification via OTP codes, and profile management.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Project](#running-the-project)
- [API Documentation](#api-documentation)
- [Endpoints Summary](#endpoints-summary)
- [Localization (Multi-language Support)](#localization-multi-language-support)
---

## Features

| Feature | Description |
|---|---|
| User Registration | Register with name, email, and password |
| Login / Logout | Token-based authentication via Sanctum |
| Email Verification | 6-digit OTP code sent to user email |
| Email Update | Change email (resets verification status) |
| Profile | Retrieve authenticated user information |
| Rate Limiting | Cooldown between OTP resend requests |
| Brute-force Protection | Max 5 attempts per OTP code |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Auth | Laravel Sanctum 4 |
| PHP | >= 8.3 |
| Database | SQLite (default, swappable) |
| Mail | Log driver (dev) / SMTP (prod) |
| Cache | Database driver |

---

## Requirements

- PHP >= 8.3
- Composer
- SQLite / MySQL / PostgreSQL
- Node.js (optional, for assets)

---

## Installation

```bash
# 1. Clone the repository
git clone <repo-url> blog-api
cd blog-api

# 2. Install dependencies
composer install

# 3. Environment setup
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. Start the development server
php artisan serve
```

The API will be available at `http://localhost:8000`.

---

## Configuration

### `.env` — Key Variables

```env
APP_NAME="Blog API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=en
APP_FALLBACK_LOCALE=en

# Database (SQLite by default)
DB_CONNECTION=sqlite

# Mail — uses "log" driver in development
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

> **Tip:** In development, emails are written to `storage/logs/laravel.log`.
> Set `MAIL_MAILER=smtp` and configure SMTP credentials for production.

---

## Running the Project

```bash
# Development server
php artisan serve

# Run tests
php artisan test

# Run code formatter
./vendor/bin/pint

# Clear all caches
php artisan optimize:clear

# Seed a test user
php artisan db:seed
```

---

## API Documentation

**Base URL:** `http://localhost:8000/api/v1`

---

### Global Headers

| Header | Required | Value | Description |
|---|---|---|---|
| `Accept` | ✅ Yes | `application/json` | All responses are JSON |
| `Content-Type` | ✅ Yes (POST/PUT) | `application/json` | Request body format |
| `Authorization` | ✅ Yes (protected) | `Bearer {token}` | Sanctum token |

---

### Response Format

**Success responses** use this structure:

```json
{
  "data": { ... },
  "message": "Operation successful."
}
```

**Error responses** use this structure:

```json
{
  "message": "Error description.",
  "errors": { ... }
}
```

---

### HTTP Status Codes Reference

| Code | Meaning |
|---|---|
| `200` | OK — Success |
| `201` | Created — Resource created |
| `401` | Unauthorized — Invalid credentials or missing token |
| `403` | Forbidden — Action not allowed |
| `404` | Not Found — Resource not found |
| `409` | Conflict — Resource already in desired state |
| `410` | Gone — Resource expired |
| `422` | Unprocessable Entity — Validation failed |
| `429` | Too Many Requests — Rate limit exceeded |

---

## Endpoints

### 1. Register

Create a new user account and receive an API token.

```
POST /api/v1/register
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Content-Type` | ✅ | `application/json` |

**Body Parameters**

| Field | Type | Required | Rules |
|---|---|---|---|
| `name` | string | ✅ | max: 255 |
| `email` | string | ✅ | valid email, unique, max: 255 |
| `password` | string | ✅ | min: 8 characters |
| `password_confirmation` | string | ✅ | must match `password` |

**Request Example**

```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
  }'
```

**✅ Success — `201 Created`**

```json
{
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "email_verified": false,
      "created_at": "2026-08-15T22:00:00.000000Z",
      "updated_at": "2026-08-15T22:00:00.000000Z"
    },
    "token": "1|abc123xyz...",
    "token_type": "Bearer"
  },
  "message": "Registered successfully."
}
```

**❌ Validation Error — `422 Unprocessable Entity`**

```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": [
      "The email has already been taken."
    ]
  }
}
```

---

### 2. Login

Authenticate a user and receive an API token.

```
POST /api/v1/login
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Content-Type` | ✅ | `application/json` |

**Body Parameters**

| Field | Type | Required | Rules |
|---|---|---|---|
| `email` | string | ✅ | valid email |
| `password` | string | ✅ | — |

**Request Example**

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "secret123"
  }'
```

**✅ Success — `200 OK`**

```json
{
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "email_verified": false,
      "created_at": "2026-08-15T22:00:00.000000Z",
      "updated_at": "2026-08-15T22:00:00.000000Z"
    },
    "token": "2|def456uvw...",
    "token_type": "Bearer"
  },
  "message": "Logged in successfully."
}
```

**❌ Invalid Credentials — `401 Unauthorized`**

```json
{
  "message": "Invalid credentials."
}
```

---

### 3. Logout 🔒

Revoke the current API token.

```
POST /api/v1/logout
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Authorization` | ✅ | `Bearer {token}` |

**Body Parameters** — None

**Request Example**

```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 2|def456uvw..."
```

**✅ Success — `200 OK`**

```json
{
  "message": "Logged out successfully."
}
```

**❌ Unauthenticated — `401 Unauthorized`**

```json
{
  "message": "Unauthenticated."
}
```

---

### 4. Profile 🔒

Get the authenticated user's profile.

```
GET /api/v1/profile
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Authorization` | ✅ | `Bearer {token}` |

**Body Parameters** — None

**Request Example**

```bash
curl -X GET http://localhost:8000/api/v1/profile \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 2|def456uvw..."
```

**✅ Success — `200 OK`**

```json
{
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified": false,
    "created_at": "2026-08-15T22:00:00.000000Z",
    "updated_at": "2026-08-15T22:00:00.000000Z"
  }
}
```

**❌ Unauthenticated — `401 Unauthorized`**

```json
{
  "message": "Unauthenticated."
}
```

---

### 5. Update Email 🔒

Change the user's email address. This **resets** the email verification status and invalidates any pending verification codes.

```
PUT /api/v1/profile/email
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Content-Type` | ✅ | `application/json` |
| `Authorization` | ✅ | `Bearer {token}` |

**Body Parameters**

| Field | Type | Required | Rules |
|---|---|---|---|
| `email` | string | ✅ | valid email, unique (excluding current user), max: 255 |

**Request Example**

```bash
curl -X PUT http://localhost:8000/api/v1/profile/email \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 2|def456uvw..." \
  -d '{
    "email": "newemail@example.com"
  }'
```

**✅ Success — `200 OK`**

```json
{
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "newemail@example.com",
    "email_verified": false,
    "created_at": "2026-08-15T22:00:00.000000Z",
    "updated_at": "2026-08-15T23:00:00.000000Z"
  },
  "message": "Email updated successfully."
}
```

**❌ Email Already Verified — `403 Forbidden`**

```json
{
  "message": "Your email is verified and cannot be changed."
}
```

**❌ Validation Error — `422 Unprocessable Entity`**

```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": [
      "The email has already been taken."
    ]
  }
}
```

---

### 6. Send Verification Code 🔒

Send a 6-digit OTP code to the user's email.

```
POST /api/v1/email-verification/send
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Authorization` | ✅ | `Bearer {token}` |

**Body Parameters** — None

**Request Example**

```bash
curl -X POST http://localhost:8000/api/v1/email-verification/send \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 2|def456uvw..."
```

**✅ Success — `200 OK`**

```json
{
  "message": "Verification code has been sent to your email."
}
```

**❌ Already Verified — `409 Conflict`**

```json
{
  "message": "Your email has already been verified."
}
```

**❌ Cooldown Active — `429 Too Many Requests`**

```json
{
  "message": "Please wait a moment and try again."
}
```

> **Note:** There is a **60-second cooldown** between send requests.
> The OTP code expires after **60 minutes**.

---

### 7. Verify Email 🔒

Verify the user's email using the 6-digit OTP code.

```
POST /api/v1/email-verification/verify
```

**Headers**

| Header | Required | Value |
|---|---|---|
| `Accept` | ✅ | `application/json` |
| `Content-Type` | ✅ | `application/json` |
| `Authorization` | ✅ | `Bearer {token}` |

**Body Parameters**

| Field | Type | Required | Rules |
|---|---|---|---|
| `code` | string | ✅ | exactly 6 digits |

**Request Example**

```bash
curl -X POST http://localhost:8000/api/v1/email-verification/verify \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 2|def456uvw..." \
  -d '{
    "code": "123456"
  }'
```

**✅ Success — `200 OK`**

```json
{
  "message": "Your email has been verified successfully."
}
```

**❌ Already Verified — `409 Conflict`**

```json
{
  "message": "Your email has already been verified."
}
```

**❌ No Code Found — `404 Not Found`**

```json
{
  "message": "No verification code found. Please request a new code."
}
```

**❌ Code Expired — `410 Gone`**

```json
{
  "message": "The verification code has expired. Please request a new code."
}
```

**❌ Invalid Code — `422 Unprocessable Entity`**

```json
{
  "message": "Invalid verification code. 3 attempts remaining."
}
```

**❌ Too Many Attempts — `429 Too Many Requests`**

```json
{
  "message": "Too many attempts. Please request a new code."
}
```

> **Note:** Maximum **5 attempts** per OTP code. After exceeding, a new code must be requested.

---

## Endpoints Summary

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| `POST` | `/api/v1/register` | ❌ | Register a new user |
| `POST` | `/api/v1/login` | ❌ | Login and get token |
| `POST` | `/api/v1/logout` | ✅ | Revoke current token |
| `GET` | `/api/v1/profile` | ✅ | Get user profile |
| `PUT` | `/api/v1/profile/email` | ✅ | Update email address |
| `POST` | `/api/v1/email-verification/send` | ✅ | Send OTP code |
| `POST` | `/api/v1/email-verification/verify` | ✅ | Verify email with OTP |

---

## Localization (Multi-language Support)

The API supports **English** and **Persian (Farsi)** responses.
You can control the response language in three ways:

### 1. Via `Accept-Language` Header (Recommended)

Set the `Accept-Language` header in your request to get responses in your preferred language.

**Example — English response:**

```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Accept: application/json" \
  -H "Accept-Language: en" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John",
    "email": "john@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
  }'
```

Response:
```json
{
  "message": "Registered successfully."
}
```

**Example — Persian response:**

```bash
curl -X POST http://localhost:8000/api/v1/register \
  -H "Accept: application/json" \
  -H "Accept-Language: fa" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "علی",
    "email": "ali@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
  }'
```

Response:
```json
{
  "message": "ثبت‌نام با موفقیت انجام شد."
}
```

---

### 2. Via `locale` Query Parameter

You can also pass the language as a query parameter.

**Example:**

```bash
# English
GET http://localhost:8000/api/v1/profile?locale=en

# Persian
GET http://localhost:8000/api/v1/profile?locale=fa
```

**Validation error example with `locale=fa`:**

```bash
curl -X POST "http://localhost:8000/api/v1/register?locale=fa" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "",
    "email": "invalid-email",
    "password": "123"
  }'
```

Response:
```json
{
  "message": "نام الزامی است.",
  "errors": {
    "name": [
      "نام الزامی است."
    ],
    "email": [
      "ایمیل وارد شده معتبر نیست."
    ],
    "password": [
      "رمز عبور باید حداقل ۸ کاراکتر باشد."
    ]
  }
}
```

---

### 3. Default via `APP_LOCALE`

If no header or query parameter is provided, the language defaults to the value of `APP_LOCALE` in your `.env` file.

```env
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
```

### Priority Order

| Priority | Source | Example |
|---|---|---|
| 1️⃣ | `Accept-Language` header | `Accept-Language: fa` |
| 2️⃣ | `locale` query parameter | `?locale=fa` |
| 3️⃣ | `APP_LOCALE` in `.env` | `APP_LOCALE=en` |

### Supported Locales

| Code | Language |
|---|---|
| `en` | English |
| `fa` | Persian (فارسی) |
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

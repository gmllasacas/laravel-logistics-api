# Platform2 REST API

![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.0%2B-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat&logo=mysql&logoColor=white)
![JWT](https://img.shields.io/badge/Auth-JWT-000000?style=flat&logo=jsonwebtokens&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker&logoColor=white)

English | [Español](README.es.md)

A Laravel 8 REST API for managing deliveries, consolidated shipments, stores, saved packages, financial/billing reports, and third-party logistics webhooks.

## Requirements

- **PHP:** `7.4` or `8.0+` (Docker images target `php:7.4-fpm-alpine`; `composer.json` allows `^7.3|^8.0`, and `composer.lock` requires `>=7.4`)
- **PHP Extensions:** `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `pdo_mysql`, `tokenizer`, `xml`, `redis`
- **Database:** MySQL 8
- **Composer:** 2.x
- **Docker & Docker Compose** (optional, for containerized setup)

---

## Architecture

```mermaid
flowchart TB
    Client["API Clients / Portals"] -->|"HTTP/JSON"| Routes["routes/api.php"]
    FarEyeWH["FarEye Webhooks"] -->|"POST /webhook/fareye/*"| Routes

    subgraph Middleware["Middleware Layer"]
        EnforceJson["EnforceJson"]
        JWT["auth:jwt (JWT Auth)"]
        FEAuth["fareye.webhook (FarEyeWebhook)"]
    end

    Routes --> Middleware
    Middleware --> Requests["FormRequests & Custom Rules"]
    Requests --> Controllers["Controllers (Delivery, Store, Package, Report, Webhook, Auth)"]

    Controllers --> Policies["Policies (DeliveryPolicy, StorePolicy)"]
    Controllers --> Repos["Repositories (Delivery, Store, Package, Report, User)"]
    Controllers --> Resources["API Resources & Collections"]

    Repos --> Models["Eloquent Models & MySQL 8"]
    Repos --> Services["Domain Services (FarEyeClient, PricingService, CommonHelpers)"]
    Repos --> Jobs["Queue Jobs (CreateOrder, CustomerCharge, DriverPay, PrintLabels, Email/SMS)"]
    Controllers --> Jobs

    Services --> FarEye["FarEye API"]
    Services --> GMaps["Google Maps APIs"]
    Services --> Pricing["Pricing Service"]
    Services --> SendGrid["SendGrid"]
    Jobs --> Services
    Jobs --> Twilio["Twilio"]
    Controllers --> Azure["Azure Blob Storage (CSV Reports)"]
```

The application follows a layered Laravel architecture under `app/` and exposes JSON endpoints via `routes/api.php`.

### Request Lifecycle

1. **Routing & Middleware** (`routes/api.php`, `app/Http/Kernel.php`)
   - `EnforceJson` forces `Accept: application/json` on API routes.
   - `auth:jwt` authenticates users via `php-open-source-saver/jwt-auth` (configured as the default `jwt` guard in `config/auth.php`).
   - `fareye.webhook` (`FarEyeWebhook`) handles incoming FarEye webhook requests.
2. **Validation** (`app/Http/Requests/`)
   - FormRequest classes validate payloads and custom domain rules (`app/Rules/` such as `DeliveryWindowStart`, `DeliveryWindowEnd`, `OpenHours`, `OrderNumber`, `StateForCountry`).
3. **Controllers & Authorization** (`app/Http/Controllers/`, `app/Policies/`)
   - Controllers handle HTTP orchestration for auth, profile/settings, point-to-point deliveries, consolidated deliveries, stores, saved packages, reports, and webhooks.
   - Policies (`DeliveryPolicy`, `StorePolicy`) enforce account/customer ownership on protected resources.
4. **Repositories & Domain Services** (`app/Repositories/`, `app/Classes/`)
   - Repositories (`DeliveryRepository`, `StoreRepository`, `PackageRepository`, `ReportRepository`, `UserRepository`, `AccountRepository`, `AddressRepository`) encapsulate database queries and persistence.
   - `FarEyeClient` maps deliveries and communicates with the FarEye API.
   - `PricingService` calculates distance (Google Maps Geocoding & Distance Matrix), package sizing, and charge estimates via the external Pricing Service.
   - `CommonHelpers` provides shared helpers (including SendGrid email dispatch).
5. **Models & Async Jobs** (`app/Models/`, `app/Jobs/`)
   - Eloquent models represent deliveries, packages, addresses, stores, customer charges, driver pay, and statuses.
   - Background jobs (`CreateOrder`, `CustomerChargeEstimation`, `FinalCustomerChargeProcess`, `FSADriverPayProcess`, `PrintLabels`, `SendEmail`, `SendSms`) handle asynchronous order submission, billing, label merging, and notifications.
6. **API Resources** (`app/Http/Resources/`)
   - Eloquent Resource and Collection classes serialize responses into consistent JSON structures.

### Key Directories

- `app/Http/Controllers/` - API endpoints (`DeliveryController`, `ConsolidatedDeliveryController`, `StoreController`, `PackageController`, `ProfileController`, `ReportController`, `WebhookController`, `AuthController`)
- `app/Repositories/` - Data access and business workflows
- `app/Classes/` - External service clients (`FarEyeClient`, `PricingService`, `CommonHelpers`)
- `app/Jobs/` - Queued background jobs
- `app/Models/` - Eloquent models
- `database/migrations/` - Database schema migrations
- `routes/api.php` - API route definitions
- `tests/Feature/` - Feature test suite

### External Integrations

- **FarEye** - Order creation/updates and delivery/package/label/POD/route/geolocation webhooks
- **Google Maps APIs** - Address geocoding and distance matrix calculations
- **Pricing Service** - Customer charge and driver pay calculations
- **SendGrid & Twilio** - Email and SMS notifications
- **Azure Blob Storage** - Storage for generated CSV reports

---

## Running the Project

### Option 1: Local Setup (PHP / Laragon)

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials (`DB_*`) and integration settings (`FAREYE_URL`, `FAREYE_BEARER`, `GOOGLE_MAPS_KEY`, `PRICING_SERVICE_URL`, `QUEUE_CONNECTION`, mail/Azure keys as needed).

3. **Generate JWT secret (if not already set in `.env`):**
   ```bash
   php artisan jwt:secret
   ```

4. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

5. **Start the API server:**
   ```bash
   php artisan serve
   ```
   The API will be available at `http://127.0.0.1:8000/api`.

6. **Run the queue worker (required when `QUEUE_CONNECTION` is not `sync`):**
   ```bash
   php artisan queue:work
   ```

---

### Option 2: Docker Compose

The repository includes `docker-compose.yml`, `Dockerfile-api`, and `Dockerfile-qworkers` running three services: `api` (Nginx + PHP 7.4 FPM on port `8080`), `qworkers` (queue worker), and `db` (MySQL 8).

1. **Build and start the containers:**
   ```bash
   docker-compose up -d --build
   ```

2. **Run migrations inside the `api` container:**
   ```bash
   docker-compose exec api php artisan migrate
   ```

3. **Access the API:**
   The API will be available at `http://localhost:8080/api`.

---

## Running Tests

Run the PHPUnit test suite (configured in `phpunit.xml`):

```bash
php artisan test
```
Or directly via PHPUnit:
```bash
./vendor/bin/phpunit
```

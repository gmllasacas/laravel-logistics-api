# Platform2 REST API

![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.0%2B-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat&logo=mysql&logoColor=white)
![JWT](https://img.shields.io/badge/Auth-JWT-000000?style=flat&logo=jsonwebtokens&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker&logoColor=white)

[English](README.md) | Español

API REST en Laravel 8 para la gestión de entregas, envíos consolidados, tiendas, paquetes guardados, reportes financieros/de facturación y webhooks de logística de terceros.

## Requisitos

- **PHP:** `7.4` u `8.0+` (las imágenes Docker usan `php:7.4-fpm-alpine`; `composer.json` permite `^7.3|^8.0` y `composer.lock` requiere `>=7.4`)
- **Extensiones de PHP:** `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `pdo_mysql`, `tokenizer`, `xml`, `redis`
- **Base de datos:** MySQL 8
- **Composer:** 2.x
- **Docker y Docker Compose** (opcional, para ejecución en contenedores)

---

## Arquitectura

```mermaid
flowchart TB
    Client["Clientes API / Portales"] -->|"HTTP/JSON"| Routes["routes/api.php"]
    FarEyeWH["Webhooks de FarEye"] -->|"POST /webhook/fareye/*"| Routes

    subgraph Middleware["Capa de Middleware"]
        EnforceJson["EnforceJson"]
        JWT["auth:jwt (JWT Auth)"]
        FEAuth["fareye.webhook (FarEyeWebhook)"]
    end

    Routes --> Middleware
    Middleware --> Requests["FormRequests y Reglas Personalizadas"]
    Requests --> Controllers["Controladores (Delivery, Store, Package, Report, Webhook, Auth)"]

    Controllers --> Policies["Policies (DeliveryPolicy, PackageSamplePolicy, StorePolicy)"]
    Controllers --> Repos["Repositorios (Delivery, Store, Package, Report, User)"]
    Controllers --> Resources["API Resources y Collections"]

    Repos --> Models["Modelos Eloquent y MySQL 8"]
    Repos --> Services["Servicios de Dominio (FarEyeClient, PricingService, CommonHelpers)"]
    Repos --> Jobs["Jobs en Cola (CreateOrder, CustomerCharge, DriverPay, PrintLabels, Email/SMS)"]
    Controllers --> Jobs

    Services --> FarEye["API de FarEye"]
    Services --> GMaps["APIs de Google Maps"]
    Services --> Pricing["Servicio de Precios"]
    Services --> SendGrid["SendGrid"]
    Jobs --> Services
    Jobs --> Twilio["Twilio"]
    Controllers --> Azure["Azure Blob Storage (Reportes CSV)"]
```

La aplicación sigue una arquitectura en capas de Laravel dentro de `app/` y expone endpoints JSON mediante `routes/api.php`.

### Ciclo de Vida de la Petición

1. **Enrutamiento y Middleware** (`routes/api.php`, `app/Http/Kernel.php`)
   - `EnforceJson` fuerza la cabecera `Accept: application/json` en las rutas de la API.
   - `auth:jwt` autentica usuarios mediante `php-open-source-saver/jwt-auth` (configurado como guard `jwt` por defecto en `config/auth.php`).
   - `fareye.webhook` (`FarEyeWebhook`) valida la firma HMAC de los webhooks entrantes de FarEye.
2. **Validación** (`app/Http/Requests/`)
   - Las clases FormRequest validan los datos de entrada y reglas de dominio (`app/Rules/` como `DeliveryWindowStart`, `DeliveryWindowEnd`, `OpenHours`, `OrderNumber`, `StateForCountry`).
3. **Controladores y Autorización** (`app/Http/Controllers/`, `app/Policies/`)
   - Los controladores gestionan la orquestación HTTP para autenticación, perfil/configuración, entregas punto a punto, entregas consolidadas, tiendas, paquetes guardados, reportes y webhooks.
   - Las Policies (`DeliveryPolicy`, `PackageSamplePolicy`, `StorePolicy`) validan la pertenencia a la cuenta/cliente en los recursos protegidos.
4. **Repositorios y Servicios de Dominio** (`app/Repositories/`, `app/Classes/`)
   - Los repositorios (`DeliveryRepository`, `StoreRepository`, `PackageRepository`, `ReportRepository`, `UserRepository`, `AccountRepository`, `AddressRepository`) encapsulan las consultas y la persistencia en base de datos.
   - `DeliveryCreationService` centraliza la validación y preparación compartida para entregas punto a punto y consolidadas.
   - `FarEyeClient` mapea las entregas y se comunica con la API de FarEye.
   - `PricingService` calcula distancias (Google Maps Geocoding y Distance Matrix), tamaño de paquetes y estimaciones de cobro mediante el servicio externo de precios.
   - `CommonHelpers` provee utilidades compartidas (incluyendo el envío de correos con SendGrid).
5. **Modelos y Jobs Asíncronos** (`app/Models/`, `app/Jobs/`)
   - Los modelos Eloquent representan entregas, paquetes, direcciones, tiendas, cargos de clientes, pagos a conductores y estados.
   - Los jobs en segundo plano (`CreateOrder`, `CustomerChargeEstimation`, `FinalCustomerChargeProcess`, `FSADriverPayProcess`, `PrintLabels`, `SendEmail`, `SendSms`) gestionan el envío de órdenes, facturación, unión de etiquetas y notificaciones.
6. **API Resources** (`app/Http/Resources/`)
   - Las clases Resource y Collection de Eloquent serializan las respuestas en estructuras JSON consistentes.

### Directorios Principales

- `app/Http/Controllers/` - Endpoints de la API (`DeliveryController`, `ConsolidatedDeliveryController`, `StoreController`, `PackageController`, `ProfileController`, `ReportController`, `WebhookController`, `AuthController`)
- `app/Repositories/` - Acceso a datos y flujos de negocio
- `app/Classes/` - Clientes de servicios externos y servicios de dominio (`DeliveryCreationService`, `FarEyeClient`, `PricingService`, `CommonHelpers`)
- `app/Jobs/` - Jobs en cola
- `app/Models/` - Modelos Eloquent
- `database/migrations/` - Migraciones del esquema de base de datos
- `routes/api.php` - Definición de rutas de la API
- `tests/Feature/` - Suite de pruebas funcionales

### Integraciones Externas

- **FarEye** - Creación/actualización de órdenes y webhooks de entregas, paquetes, etiquetas, PODs, rutas y geolocalización
- **Google Maps APIs** - Geocodificación de direcciones y cálculo de matriz de distancias
- **Pricing Service** - Cálculo de tarifas al cliente y pagos a conductores
- **SendGrid y Twilio** - Notificaciones por correo electrónico y SMS
- **Azure Blob Storage** - Almacenamiento de reportes CSV generados

---

## Cómo Ejecutar el Proyecto

### Opción 1: Ejecución Local (PHP / Laragon)

1. **Instalar dependencias:**
   ```bash
   composer install
   ```

2. **Configurar el entorno:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Actualiza `.env` con tus credenciales de MySQL (`DB_*`) y las variables de integración (`FAREYE_URL`, `FAREYE_BEARER`, `GOOGLE_MAPS_KEY`, `PRICING_SERVICE_URL`, `QUEUE_CONNECTION`, correo y Azure según corresponda).

3. **Generar el secreto JWT (si aún no está configurado en `.env`):**
   ```bash
   php artisan jwt:secret
   ```

4. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Iniciar el servidor de la API:**
   ```bash
   php artisan serve
   ```
   La API estará disponible en `http://127.0.0.1:8000/api`.

6. **Ejecutar el worker de colas (necesario si `QUEUE_CONNECTION` no es `sync`):**
   ```bash
   php artisan queue:work
   ```

---

### Opción 2: Docker Compose

El repositorio incluye `docker-compose.yml`, `Dockerfile-api` y `Dockerfile-qworkers` con tres servicios: `api` (Nginx + PHP 7.4 FPM en el puerto `8080`), `qworkers` (worker de colas) y `db` (MySQL 8).

1. **Construir e iniciar los contenedores:**
   ```bash
   docker-compose up -d --build
   ```

2. **Ejecutar las migraciones dentro del contenedor `api`:**
   ```bash
   docker-compose exec api php artisan migrate --seed
   ```

3. **Acceder a la API:**
   La API estará disponible en `http://localhost:8080/api`.

---

## Ejecutar Pruebas

Ejecuta la suite de pruebas con PHPUnit (configurada en `phpunit.xml`):

```bash
php artisan test
```
O directamente con PHPUnit:
```bash
./vendor/bin/phpunit
```

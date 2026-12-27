# Glow Beauty Salon Booking System

A full stack salon booking application built for the Ezitech Full Stack Development internship. Customers can browse services and staff, create an account, and book an appointment. An authenticated admin can review and manage bookings and staff availability.

## Demo Video

Watch the project demonstration: [Glow Beauty Salon Booking System Demo](https://drive.google.com/file/d/1vSfsu25yhkfW0-BU64o2cXPcvdUrlXYI/view?usp=sharing)

## Live application

- Customer website: https://glow-beauty-salon-booking.vercel.app/
- Admin Dashboard: https://glow-beauty-salon-booking.vercel.app/admin
- Laravel API: https://glow-salon-api.wasmer.app/api
- API health/catalog checks: `/services` and `/staff` (append each path to the API URL)
- Frontend repository: https://github.com/zarlalaYousafzai510/glow-beauty-salon-booking
- Backend repository (this repository): https://github.com/zarlalaYousafzai510/glow-salon-api

## Architecture

- The separate `glow-beauty-salon-booking` repository contains the React 19 + Vite app deployed to Vercel.
- This repository root: Laravel 12 REST API with Sanctum token authentication, deployed to Wasmer.
- TiDB Cloud Starter: MySQL-compatible production database. Laravel migrations create the schema and the starter catalog migration adds sample services and staff during deployment.

The production frontend API base URL is set in `src/api.js` in the frontend repository. In local development, `VITE_API_URL` can override the local API URL.

## Prerequisites

- PHP 8.2 or newer and Composer
- Node.js 20.19+ or 22.12+ and npm (Vite 8 requirement)
- Git
- SQLite for the simplest local setup, or a MySQL-compatible database such as TiDB

## Run locally with SQLite

Open two terminals from the backend repository root.

### Terminal 1: backend API

```bash
git clone https://github.com/zarlalaYousafzai510/glow-salon-api.git
cd glow-salon-api
composer install
copy .env.example .env
php artisan key:generate
```

On macOS/Linux, use `cp .env.example .env` instead of `copy`.

Set these values in `.env` for SQLite:

```dotenv
APP_NAME="Glow Beauty Salon"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
```

Create the empty SQLite file if it does not exist:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

The API is now at `http://127.0.0.1:8000/api`.

### Terminal 2: frontend

```bash
git clone https://github.com/zarlalaYousafzai510/glow-beauty-salon-booking.git
cd glow-beauty-salon-booking
npm install
```

Create `.env.local` in the frontend folder:

```dotenv
VITE_API_URL=http://127.0.0.1:8000/api
```

Then start Vite:

```bash
npm run dev
```

Open the local URL printed by Vite, usually `http://localhost:5173`.

## Production environment variables

Configure secrets in the host dashboard, not in Git. Never commit `.env`, database passwords, tokens, or `APP_KEY`.

### Wasmer backend

Set the Laravel production environment in Wasmer's app environment settings:

```dotenv
APP_NAME="Glow Beauty Salon"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://glow-salon-api.wasmer.app
APP_KEY=<generated Laravel application key>
DB_CONNECTION=mysql
DB_HOST=<TiDB host>
DB_PORT=4000
DB_DATABASE=<TiDB database name>
DB_USERNAME=<TiDB username>
DB_PASSWORD=<TiDB password>
```

Use the TiDB connection details shown in TiDB Cloud. Keep TLS enabled for the database connection. Wasmer starts the app with `php artisan migrate --force` before serving HTTP, so schema changes are applied during deployment. Do not put production credentials in this README or frontend variables.

### Vercel frontend

The deployed frontend currently points to the Wasmer API in `src/api.js`; no secret belongs in Vercel for this public API URL. For local development, set `VITE_API_URL` as shown above. If changing the production API host, update `src/api.js` and redeploy the Vercel project.

## Booking and admin usage

1. Open the live website and choose a service and stylist.
2. Fill in the booking form and submit. Registration/login is available from the site navigation; authenticated customer bookings are sent to the API.
3. Sign in with the separately provisioned admin account to open the admin dashboard and review/manage bookings and staff availability.

Public registration always creates a customer. It cannot grant admin privileges. For local development only, an authorized developer can register a user, then promote that account in Laravel Tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'admin@example.test')->first();
$user->role = 'admin';
$user->save();
```

Use a private, strong password and a trusted database/admin process for production account provisioning. Never share an admin password in GitHub or this README.

## API overview

- `POST /api/register` — create a customer account (`name`, `email`, `password`, `password_confirmation`).
- `POST /api/login` — receive a Sanctum bearer token.
- `GET /api/services` — list active salon services.
- `GET /api/staff` — list staff.
- `POST /api/bookings` — create a booking (authenticated customer).
- `GET /api/my-bookings` — list the signed-in customer's bookings.
- Admin-only `/api/bookings` routes — list, inspect, update, and delete bookings.
- Admin-only `/api/staff/{id}/availability` routes — view/update staff availability.

Protected endpoints require `Authorization: Bearer <token>` and JSON requests accept/return JSON. Admin endpoints require a user whose database role is `admin`.

## Deployment and troubleshooting

- Wasmer backend app: https://glow-salon-api.wasmer.app/
- Vercel frontend: https://glow-beauty-salon-booking.vercel.app/
- If services/staff do not appear, open `/api/services` and `/api/staff` on the API host and check Wasmer deployment logs and TiDB credentials.
- If browser requests fail, verify the backend CORS allow-list includes the exact Vercel production origin and that the latest backend deployment is Ready.
- If a booking fails, check that the user is logged in, the selected service/staff/date/time are valid, and the API response shown in the browser.
- Never use `APP_DEBUG=true` in production.

## Repositories

The frontend and backend are maintained in separate GitHub repositories. This backend repository is the main handoff URL; the frontend repository is linked above and in the task description.


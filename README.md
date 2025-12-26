# PLC

## Setup

1. Copy environment file:
   `cp .env.example .env`
2. Install PHP dependencies:
   `composer install`
3. Install JS dependencies:
   `npm install`
4. Generate app key:
   `php artisan key:generate`
5. Run migrations:
   `php artisan migrate`
6. Link storage (if needed):
   `php artisan storage:link`

## Development

- Start the backend: `php artisan serve`
- Start the frontend: `npm run dev`

## Build

- `npm run build`

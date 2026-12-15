# Deploying CampusConnect API (Render + Supabase)

## Render settings
- New → Web Service → connect this repo
- Language/Runtime: **Docker**
- Region: Singapore · Instance type: Free
- Health check path: `/api/v1/health`

## Environment variables (Render → Environment)
Use the **Session pooler** details from Supabase → Connect (NOT the "Direct connection",
which is IPv6-only and Render can't reach it).

| Key | Value |
|---|---|
| APP_NAME | CampusConnect |
| APP_ENV | production |
| APP_DEBUG | false |
| APP_KEY | the APP_KEY from your local .env (starts with base64:) |
| APP_URL | https://YOUR-SERVICE.onrender.com |
| DB_CONNECTION | pgsql |
| DB_HOST | aws-0-ap-southeast-1.pooler.supabase.com (your pooler host) |
| DB_PORT | 5432 |
| DB_DATABASE | postgres |
| DB_USERNAME | postgres.YOUR-PROJECT-REF |
| DB_PASSWORD | your Supabase database password |
| DB_SSLMODE | require |
| SESSION_DRIVER | database |
| CACHE_STORE | database |
| QUEUE_CONNECTION | sync |
| LOG_CHANNEL | stderr |
| CORS_ALLOWED_ORIGINS | https://YOUR-APP.vercel.app (optional if the name starts with campusconnect) |
| RUN_SEEDER | true  ← first deploy only, then delete it |

Tables are created automatically (`php artisan migrate --force`) every time the service starts.

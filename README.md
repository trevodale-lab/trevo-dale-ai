# TREVO AI

TREVO AI is a Laravel application with one home route:

- Guests see the landing page and can sign in or create an account there.
- Signed-in users chat with Groq, and their conversations are saved to SQLite locally or PostgreSQL when deployed.
- Admins can open the user and chat dashboard from the chat sidebar.

## Local setup

Requirements: PHP 8.2+, Composer, Node.js, and npm.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
npm.cmd ci
npm.cmd run build
php artisan serve
```

Run `php artisan key:generate` only when `APP_KEY` is blank; changing an existing key invalidates encrypted data and sessions. Set `GROQ_API_KEY` in `.env` to enable chat responses. `GROQ_MODEL` defaults to `openai/gpt-oss-20b`, which has usage-based pricing; do not assume this model is free. Check Groq’s current pricing, account access, and rate limits before use. On Windows, use `npm.cmd` from PowerShell if script execution blocks `npm.ps1`.

To use Neon locally instead of SQLite, set `DB_CONNECTION=pgsql`, `DB_URL` to Neon’s newly rotated pooled SSL URL, and `DB_DIRECT_URL` to its direct (non-pooled) SSL URL in your untracked `.env`. Laravel 12 migrations use the direct connection: run `php artisan migrate --database=pgsql_direct`. Never commit `.env` or paste either connection string into source files.

## Tests

```powershell
php artisan test
```

## Render free demo

The repository includes a Docker-based Render Blueprint in `render.yaml`. It builds PHP dependencies and Vite assets, serves Laravel with Apache using Neon’s pooled connection, and runs pending migrations over Neon’s direct connection when the container starts.

1. Create a Groq API key and rotate any previously exposed Gemini key or Neon database password before deployment. Secrets shared in chat should be considered compromised.
2. In Render, create a **Blueprint** and connect this repository's `main` branch.
3. Set `DB_URL` to Neon’s pooled URL and `DB_DIRECT_URL` to its direct (non-pooled) URL, both with SSL enabled. Also provide `APP_KEY` and `GROQ_API_KEY` as secret environment variables. Generate a Laravel key locally with `php artisan key:generate --show`; don't commit it or paste it into chat.
4. Wait for the Docker build and deployment to finish. Render assigns the service URL; if it isn't `https://trevo-ai.onrender.com`, update `APP_URL` in the Render service environment and redeploy.

Free Render web services spin down after 15 minutes without traffic and can take about a minute to wake up. Their filesystem is ephemeral, so the app uses Neon PostgreSQL rather than SQLite for persistent relational data. Neon free-tier quotas and compute scale-to-zero behavior apply; check Neon’s current limits and keep a backup of important data. This setup is for demos, not production.

Changing `DB_URL` to Neon does not copy data from an existing Render PostgreSQL database. Export and import existing users and chats before switching if you need to keep them. Removing the Wasmer configuration files also does not delete the existing Wasmer app or migrate its data; export Wasmer data separately if needed.

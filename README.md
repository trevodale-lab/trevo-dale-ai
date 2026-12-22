# TREVO AI

TREVO AI is a Laravel application with one home route:

- Guests see the landing page and can sign in or create an account there.
- Signed-in users chat with Gemini, and their conversations are saved to PostgreSQL.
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

Run `php artisan key:generate` only when `APP_KEY` is blank; changing an existing key invalidates encrypted data and sessions. Set `GEMINI_API_KEY` in `.env` to enable chat responses. `GEMINI_MODEL` defaults to `gemini-2.0-flash`. On Windows, use `npm.cmd` from PowerShell if script execution blocks `npm.ps1`.

## Tests

```powershell
php artisan test
```

## Render free demo

The repository includes a Docker-based Render Blueprint in `render.yaml`. It builds PHP dependencies and Vite assets, serves Laravel with Apache, connects to Render PostgreSQL, and runs pending migrations when the container starts.

1. Rotate any API key that has been exposed, then push this repository to GitHub.
2. In Render, create a **Blueprint** and connect this repository's `main` branch. Review `render.yaml` and choose the free plans.
3. When prompted, provide `APP_KEY` and `GEMINI_API_KEY` as secret environment variables. Generate a Laravel key locally with `php artisan key:generate --show`; don't commit it or paste it into chat.
4. Wait for the Docker build and deployment to finish. Render assigns the service URL; if it isn't `https://trevo-ai.onrender.com`, update `APP_URL` in the Render service environment and redeploy.

Free Render web services spin down after 15 minutes without traffic and can take about a minute to wake up. Their filesystem is ephemeral, so the app uses PostgreSQL rather than SQLite for persistent relational data. **Free Render PostgreSQL expires 30 days after creation**; back up the data and upgrade or migrate before then. This setup is for demos, not production.

Removing the Wasmer configuration files does not delete the existing Wasmer app or migrate its data. Any existing Wasmer users and chats must be exported and imported separately if you need to keep them.

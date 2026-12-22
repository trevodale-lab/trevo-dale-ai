# TREVO AI

TREVO AI is a Laravel application with one home route:

- Guests see the landing page and can sign in or create an account there.
- Signed-in users chat with Gemini, and their conversations are saved to the configured database.
- Admins can open the user and chat dashboard from the chat sidebar.

## Local setup

Requirements: PHP 8.2+, Composer, Node.js, and npm.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
npm.cmd install
npm.cmd run build
php artisan serve
```

Run `php artisan key:generate` only when `APP_KEY` is blank; changing an existing key invalidates encrypted data and sessions. Set `GEMINI_API_KEY` in `.env` to enable chat responses. `GEMINI_MODEL` defaults to `gemini-2.0-flash`. On Windows, use `npm.cmd` from PowerShell if script execution blocks `npm.ps1`.

## Tests

```powershell
php artisan test
```

## Wasmer Edge

The app uses `wasmer.toml` to run PHP and `app.yaml` for the Edge app and persistent `/data` volume. Before deploying:

1. Build the frontend and install production PHP dependencies:

   ```powershell
   npm.cmd install
   npm.cmd run build
   composer install --no-dev --prefer-dist --optimize-autoloader
   ```

2. In the Wasmer dashboard, open **trevo-ai → Environment Variables** and add `APP_KEY` and `GEMINI_API_KEY`; save and redeploy. Generate a production key with `php artisan key:generate --show`. Do not put secret values in `app.yaml` or source control. The CLI also supports:

   ```powershell
   wasmer app secrets create APP_KEY "base64:YOUR_PRODUCTION_KEY"
   wasmer app secrets create GEMINI_API_KEY "YOUR_GEMINI_KEY"
   ```

3. `app.yaml` runs a pre-deployment migration job that creates `/data/database.sqlite` if needed and applies pending migrations. This works without app SSH; the database remains on the mounted `/data` volume.
4. Deploy with:

   ```powershell
   wasmer login
   wasmer deploy
   ```

# Rem Jajan

A web-first expense tracker built with Laravel 12, Blade, Livewire authentication, and SQLite for local development. Each account has its own expenses, categories, daily spending limit, and optional monthly budget.

## Local setup

Requirements: PHP 8.2+, Composer, and Node.js/npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`, create an account, and start recording expenses and income. Income entries are recorded manually when received and can be marked as fixed or extra. The signed-in account is required to access the dashboard.

The Income tab shows monthly totals and the income history. The Reports tab compares monthly income and expenses and includes a CSV download of all expenses belonging to the signed-in account.

Set a monthly budget from the dashboard to see the amount used, remaining budget (which can go negative), and net balance from income minus expenses. Crossing a daily or monthly limit prompts for confirmation but does not prevent recording the expense.

Run the test suite with:

```powershell
php artisan test
```

## Public deployment

Use a managed MySQL database, set production environment variables (`APP_ENV=production`, `APP_DEBUG=false`, a unique `APP_KEY`, and HTTPS), configure outgoing mail, and serve the Laravel `public` directory as the web root. Apply migrations with `php artisan migrate --force` and arrange regular database backups. Email verification and production mail delivery should be configured before opening registration to the public.

The current interface is a responsive website and works in mobile browsers; it does not require a separate native mobile application.

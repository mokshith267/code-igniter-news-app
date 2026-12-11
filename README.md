# CodeIgniter 4 News App

A lightweight CodeIgniter 4 news archive application with SQLite3 storage, user authentication (`Login` / `Create Account`), and full news CRUD (`Create`, `View`, `Edit`, `Delete`).

## Features

- **News Archive (`/`, `/news`)**: Lists published articles with `View article` links.
- **Article View (`/news/<slug>`)**: Full article view with `Edit` and `Delete` actions for signed-in users.
- **User Accounts (`/register`, `/login`, `/logout`)**: Account registration and session authentication with hashed passwords and CSRF protection.
- **Database Migrations & Seeder**: Creates `news` and `users` tables in SQLite3 (`writable/news.db`) and seeds 6 sample articles plus a demo `admin` account (`admin` / `admin123`).

## Project Structure

- `app/Controllers/` — `News.php`, `Auth.php`
- `app/Models/` — `NewsModel.php`, `UserModel.php`
- `app/Views/` — `templates/` (`header.php`, `footer.php`), `news/` (`index.php`, `view.php`, `create.php`, `edit.php`), `auth/` (`login.php`, `register.php`)
- `app/Database/` — Migrations and `NewsSeeder.php`
- `app/Config/` — `Routes.php`, `Database.php`, `App.php`, `Filters.php`
- `public/css/style.css` — Page styles
- `tests/feature/NewsTest.php` — PHPUnit feature tests

## Setup & Running Locally

Requires **PHP 8.2+** (with `sqlite3`, `intl`, and `mbstring` extensions) and **Composer**.

1. Install dependencies:
   ```powershell
   composer install
   ```
2. Create `.env` from `env` (or configure SQLite3):
   ```powershell
   copy env .env
   ```
3. Run database migrations and seed sample news:
   ```powershell
   composer migrate
   composer seed
   ```
4. Start the local development server on `http://localhost:8085`:
   ```powershell
   .\serve.bat
   # or: composer serve
   ```

## Running Tests

```powershell
composer test
```

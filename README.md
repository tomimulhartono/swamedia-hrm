# Swamedia HRM

Human Resource Management application built on **CodeIgniter 4.7**: attendance check-in/out with break logs, monthly performance report (PDF), leave requests, plus e-Office and HRM module pages.

## Requirements

- PHP 8.2+ with `intl`, `mbstring`, `mysqli`
- Composer 2
- MySQL / MariaDB

## Setup

```sh
composer install
cp env .env
# set app.baseURL, database.default.*, and encryption.key (php spark key:generate)
php spark serve
```

Point the web server document root at `public/`.

## Routes

| Method   | URI                                   | Description              |
| -------- | ------------------------------------- | ------------------------ |
| GET/POST | `/login`                              | Sign in                  |
| POST     | `/logout`                             | Sign out                 |
| GET      | `/dashboard`                          | Attendance dashboard     |
| POST     | `/dashboard/attendance`               | Check in                 |
| POST     | `/dashboard/break`, `/dashboard/work` | Start / end break        |
| POST     | `/dashboard/leave`                    | Check out                |
| GET/POST | `/time-management/performance`        | Monthly attendance       |
| GET      | `/time-management/performance/print`  | Download own report PDF  |
| GET      | `/time-management/leave`              | Leave requests           |
| POST     | `/time-management/leave/submit`       | Submit leave request     |

Every route except `/login` requires an authenticated session (`auth` filter).

## Security

- Passwords use `password_hash()`; legacy MD5 hashes are upgraded on first successful login.
- Login is throttled (5 attempts/min per username + IP), uses a generic error message, and regenerates the session ID.
- CSRF protection on every POST (forms and AJAX), secure headers, invalid-character filter.
- All state changes are POST-only; users can only read their own attendance, break logs, and reports.
- Output in views is escaped with `esc()`.

## Structure

```
app/          Config, Controllers, Filters, Models, Views
public/       Front controller and theme assets (public/assets)
writable/     Cache, logs, sessions
tests/        PHPUnit tests
```

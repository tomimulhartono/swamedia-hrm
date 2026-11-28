<div align="center">

<img src="docs/screenshots/banner.png" alt="Swamedia HRM" width="100%">

### Human Resource Management on CodeIgniter 4

Daily attendance with standup notes and break logs, a monthly performance report you can download as PDF,<br>
leave requests, and e-Office and HRM module pages, all behind a secure login.

![CodeIgniter](https://img.shields.io/badge/CodeIgniter_4.7-EF4223?style=flat-square&logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![TCPDF](https://img.shields.io/badge/PDF-TCPDF-dc2626?style=flat-square)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

</div>

---

## 📸 Screenshots

<img src="docs/screenshots/login.png" alt="Login page" width="100%">

**Attendance dashboard.** Check in with your status, location and standup answers. After that, the dashboard shows your get-in time and expected leave time.

<img src="docs/screenshots/attendance.png" alt="Dashboard before and after check-in" width="100%">

**Breaks.** While you are checked in, the dashboard lets you start a break or go home. During a break it only offers **Back To Work**.

<img src="docs/screenshots/breaks.png" alt="Break and go-home dialogs" width="100%">

**Time management.** A monthly attendance report with lateness and break logs, and the leave request form.

<img src="docs/screenshots/time-management.png" alt="Performance report and leave request" width="100%">

<sub>Screenshots use demo data.</sub>

## ✨ Features

| Module | What it does |
| --- | --- |
| 🕘 **Attendance** | Check in as WFO, WFH, hybrid, leave or sick, with location and a daily standup (*how do you feel*, *yesterday*, *today*, *blockers*). Lateness is calculated against a 09:00 start and a 9-hour workday. |
| ☕ **Break log** | Start and end breaks; every break is logged against the day's attendance. |
| 🏠 **Check out** | Record leave time once your day is done. |
| 📈 **Performance** | Filter attendance by month and year, view break logs per day, and download your own report as a PDF. |
| 🌴 **Leave requests** | Submit a leave request with dates, type, approver and notes; end date must not be before start date. |
| 🗂️ **e-Office pages** | Announcements, inbox, outbox, new message, rules, employee info and calendar. |
| 👤 **HRM pages** | Personal information, permits, leave, travel and expenses, medical claims and BPJS. |

## 🧭 A day in the app

```mermaid
stateDiagram-v2
    [*] --> NotCheckedIn
    NotCheckedIn --> Working: POST /dashboard/attendance
    Working --> OnBreak: POST /dashboard/break
    OnBreak --> Working: POST /dashboard/work
    Working --> CheckedOut: POST /dashboard/leave
    CheckedOut --> [*]
```

## 📡 Routes

| Method | URI | Description |
| --- | --- | --- |
| `GET` `POST` | `/login` | Sign in |
| `POST` | `/logout` | Sign out |
| `GET` | `/dashboard` | Attendance dashboard |
| `POST` | `/dashboard/attendance` | Check in |
| `POST` | `/dashboard/break`, `/dashboard/work` | Start / end break |
| `POST` | `/dashboard/leave` | Check out |
| `GET` `POST` | `/time-management/performance` | Monthly attendance |
| `GET` | `/time-management/performance/print` | Download own report PDF |
| `GET` | `/time-management/leave` | Leave requests |
| `POST` | `/time-management/leave/submit` | Submit leave request |

Every route except `/login` requires an authenticated session (`auth` filter).

## 🚀 Getting started

Requirements: PHP 8.2+ with `intl`, `mbstring` and `mysqli`, Composer 2, MySQL or MariaDB.

```sh
composer install
cp env .env
# set app.baseURL, database.default.*, and encryption.key (php spark key:generate)
php spark serve
```

Point the web server document root at `public/`.

## 🔒 Security

- Passwords use `password_hash()`; legacy MD5 hashes are upgraded on first successful login.
- Login is throttled (5 attempts per minute per username + IP), uses a generic error message, and regenerates the session ID.
- CSRF protection on every POST (forms and AJAX), secure headers and an invalid-character filter.
- All state changes are POST-only; users can only read their own attendance, break logs and reports.
- Output in views is escaped with `esc()`.

## 📁 Structure

```
app/          Config, Controllers, Filters, Models, Views
public/       Front controller and theme assets (public/assets)
writable/     Cache, logs, sessions
tests/        PHPUnit tests
```

## 📄 License

The [LICENSE](LICENSE) file is the MIT license that ships with the CodeIgniter 4 framework.

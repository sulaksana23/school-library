# School Library

English | [Bahasa Indonesia](README.id.md)

![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20?logo=laravel&logoColor=white) ![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=white) ![MySQL 8](https://img.shields.io/badge/MySQL-8-4479a1?logo=mysql&logoColor=white) ![License: MIT](https://img.shields.io/badge/License-MIT-16a34a)

A school library app for browsing books, requesting loans and tracking returns. An admin approves each new account before it can borrow. The interface is in Indonesian.

## Features

**For visitors and members**

- Search the catalogue, filter by category and open book details.
- Request loans, renew them once and follow the loan history.
- Join a waiting list for a book that is out. The next in line gets an email and a notice on their home page. The copy is not held for them, and after two days the next member is told.
- Save books for later, and review books they have returned.
- Read a book as a PDF when the library has the right to share it.
- Reset a forgotten password by email.

**For library staff**

- **Service desk**: find a member, scan or type a book code to lend it, and take books back on one page.
- **Barcode labels**: print Code 128 labels on A4 and scan them at the service desk.
- **Settings page**: change the library name, loan length, limits and fines without editing files.
- Attach a PDF to a book, up to 20 MB. Staff must confirm that the library may share it, and only active accounts can open it.
- Approve accounts and loan requests, and record fine payments.
- Manage books, covers and categories. CSV import adds every row or none.
- Charts of loans over time, by category and by book, plus overdue loans and unpaid fines. Reports can be printed or downloaded as CSV.
- Email reminders go out the day before a loan is due, and 1, 3 and 7 days after it is late.

The layout is compact, works on phones, and has a light and a dark theme. The menus have icons, password fields have a show button, and pages fade in gently. Animations turn off when the device asks for reduced motion.

![Sign in page with a show password button](docs/images/login.png)

![Catalogue with search, categories and book covers](docs/images/catalogue.png)

![Service desk with a member's loans](docs/images/service-desk.png)

![Printable book labels with barcodes](docs/images/book-labels.png)

![Admin dashboard with loan charts](docs/images/admin-dashboard.png)

![Library report with popular books, overdue loans and fines](docs/images/reports.png)

The app also enforces the rules a librarian would:

- Accounts that aren't active can't sign in.
- A member can't borrow the same title twice at once.
- A member can have up to 5 books requested or on loan.
- Books with no stock can't be borrowed.
- Stock goes down when a book is handed over and up when it is returned.
- Late books cost Rp 1,000 per book per day. Members with a late book or an unpaid fine can't borrow or renew.
- Books and members with loan history can't be deleted.

## Quick start

You need Docker with Docker Compose.

```bash
git clone https://github.com/sulaksana23/school-library.git
cd school-library
cp .env.example .env
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose up -d
docker run --rm -v "$PWD":/app -w /app node:22-alpine sh -c "npm ci && npm run build"
docker exec perpus-app php artisan migrate --force
docker exec perpus-app php artisan db:seed --force
docker exec perpus-app php artisan storage:link
```

Open `http://localhost:8091` and sign in with a sample account. The password is `password123` for all three.

| Role | Email |
| --- | --- |
| Admin | `admin@perpus.test` |
| Active member | `user@perpus.test` |
| Member awaiting approval | `pending@perpus.test` |

Seeding also adds 20 books and a year of sample loans, so the charts have data. All of it is for local use only. Don't run `db:seed` on a public server.

## Starting with real data

Skip `db:seed` and create your own admin instead. The command asks for a password.

```bash
docker exec -it perpus-app php artisan library:admin you@example.com --name="Your Name"
```

The included `docker-compose.yml` is for local use. On a public server set `APP_ENV=production` and `APP_DEBUG=false`, change the database passwords and serve the app over HTTPS.

## Book covers

Books without a cover image get a drawn one, with its own pattern and the colours of its category. To download real covers from Open Library:

```bash
docker exec perpus-app php artisan library:covers
```

It fills in only missing covers, and only when the title and author match. Check the results, because it can pick an edition in another language. Covers belong to their publishers, so the images stay in `storage` and are not part of this repository. You can also upload a cover on a book's edit page.

## Updating

After pulling a new version:

```bash
docker exec perpus-app php artisan migrate --force
docker run --rm -v "$PWD":/app -w /app node:22-alpine sh -c "npm ci && npm run build"
```

## How a loan works

```mermaid
flowchart LR
    A[Member requests books] --> B{Admin reviews}
    B -->|Rejects| C[Rejected]
    B -->|Approves| D[Approved]
    D -->|Books handed over| E[On loan, 7 days]
    E -->|Renewed once, if not late| E
    E -->|Admin takes books back| F{Late?}
    F -->|No| G[Returned]
    F -->|Yes| H[Returned with a fine]
    H -->|Admin records payment| G
```

The loan period starts when the books are handed over. Only an admin can mark them as returned.

| Member dashboard | Book reviews |
| --- | --- |
| ![Member dashboard with a due date notice](docs/images/member-dashboard.png) | ![Review form and member reviews](docs/images/reviews.png) |

## Settings

Staff can change everything here except the time zone on the **Pengaturan** page. The values in `.env` are the starting point:

| Setting | Default | Meaning |
| --- | --- | --- |
| `LIBRARY_NAME` | `Perpustakaan` | Name in the header and emails |
| `LIBRARY_LOAN_DAYS` | `7` | Length of a loan |
| `LIBRARY_MAX_BOOKS` | `5` | Books one member can have at once |
| `LIBRARY_RENEWAL_DAYS` | `7` | Days added by a renewal |
| `LIBRARY_MAX_RENEWALS` | `1` | Renewals per loan |
| `LIBRARY_FINE_PER_DAY` | `1000` | Fine in rupiah per book per day, `0` for none |
| `LIBRARY_TIMEZONE` | `Asia/Jakarta` | Time zone for due dates |

Reminders, waiting list emails and password resets need working `MAIL_*` settings. The `scheduler` container sends reminders and moves the waiting list on at 07:00. Without Docker, run `php artisan schedule:run` every minute from cron.

## Useful commands

```bash
docker exec perpus-app php artisan test
docker logs -f perpus-app
docker exec perpus-app php artisan optimize:clear
```

Vercel setup and troubleshooting are in the [Indonesian guide](README.id.md).

## License

[MIT](LICENSE)

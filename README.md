# School Library

English | [Bahasa Indonesia](README.id.md)

![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20?logo=laravel&logoColor=white) ![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=white) ![MySQL 8](https://img.shields.io/badge/MySQL-8-4479a1?logo=mysql&logoColor=white) ![License: MIT](https://img.shields.io/badge/License-MIT-16a34a)

A school library app for browsing books, requesting loans and tracking returns. An admin approves each new account before it can borrow. The interface is in Indonesian.

## Features

- **Visitors** browse the catalogue, search, filter by category and open book details.
- **Members** request loans, renew them once, follow their loan history and review books they have returned.
- **Admins** manage books, covers and categories, approve accounts, hand books over and take them back, and record fine payments.
- **Dashboard and reports** chart loans over time, by category and by book, and list overdue loans and fines. Reports can be printed or downloaded as CSV.
- **Service desk**: staff find a member, scan a book code to lend it, and take books back in one place.
- **Waiting list**: members queue for a book that is out and hear by email and on their home page when it is back.
- **Real covers**: `php artisan library:covers` downloads missing cover images from Open Library.
- **Saved books**, a light and dark theme, and **password reset** by email.
- Every page works on a phone.
- **CSV import and export** for the book list. An import adds every row or none.
- **Email reminders** go out the day before a loan is due, and 1, 3 and 7 days after it is late.

![Catalogue front page with books on a shelf](docs/images/catalogue.png)

![Service desk with a member's loans](docs/images/service-desk.png)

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

These accounts are for local use only. Don't seed them on a public server.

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

Set these in `.env`:

| Setting | Default | Meaning |
| --- | --- | --- |
| `LIBRARY_LOAN_DAYS` | `7` | Length of a loan |
| `LIBRARY_MAX_BOOKS` | `5` | Books one member can have at once |
| `LIBRARY_RENEWAL_DAYS` | `7` | Days added by a renewal |
| `LIBRARY_MAX_RENEWALS` | `1` | Renewals per loan |
| `LIBRARY_FINE_PER_DAY` | `1000` | Fine in rupiah per book per day, `0` for none |
| `LIBRARY_TIMEZONE` | `Asia/Jakarta` | Time zone for due dates |

Reminders need working `MAIL_*` settings. The `scheduler` container sends them at 07:00. Without Docker, run `php artisan schedule:run` every minute from cron.

## Useful commands

```bash
docker exec perpus-app php artisan test
docker logs -f perpus-app
docker exec perpus-app php artisan optimize:clear
```

Illustrated steps, Vercel setup and troubleshooting are in the [Indonesian guide](README.id.md).

## License

[MIT](LICENSE)

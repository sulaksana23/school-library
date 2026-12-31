# School Library

English | [Bahasa Indonesia](README.id.md)

![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20?logo=laravel&logoColor=white) ![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=white) ![MySQL 8](https://img.shields.io/badge/MySQL-8-4479a1?logo=mysql&logoColor=white) ![License: MIT](https://img.shields.io/badge/License-MIT-16a34a)

A school library app for browsing books, requesting loans and tracking returns. An admin approves each new account before it can borrow. The interface is in Indonesian.

## Features

- **Visitors** browse the catalogue, search, filter by category and open book details.
- **Members** request loans and see their own loan history. Each loan gets a code and a due date 7 days ahead.
- **Admins** manage books, covers and categories, approve accounts, and move loans from request to return.

The app also enforces the rules a librarian would:

- Accounts that aren't active can't sign in.
- A member can't borrow the same title twice at once.
- Books with no stock can't be borrowed.
- Stock goes down when a book is handed over and up when it is returned.

## Quick start

You need Docker with Docker Compose.

```bash
git clone https://github.com/sulaksana23/school-library.git
cd school-library
docker compose up -d --build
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

1. A member requests a book, and the loan starts as `pending`.
2. An admin approves or rejects it.
3. The admin marks it `borrowed` when the book is handed over.
4. The admin marks it `returned` when the book comes back.

## Useful commands

```bash
docker exec perpus-app php artisan test
docker logs -f perpus-app
docker exec perpus-app php artisan optimize:clear
```

Illustrated steps, Vercel setup and troubleshooting are in the [Indonesian guide](README.id.md).

## License

[MIT](LICENSE)

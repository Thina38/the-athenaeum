# The Athenæum — local configuration

## Web server

Use the **prototype directory as the website document root**. The PHP files,
navigation, forms and redirects use paths such as `/auth/login.php` and
`/assets/css/style.css`. Serving the parent directory and opening
`/prototype/` will resolve those paths incorrectly. Keep notes and database
scripts outside the document root.

Use PHP 8.2 or newer with PDO MySQL, mbstring, ctype, sessions and a writable
session directory. Use MySQL 8.4 with InnoDB. The cover picker uses the PHP
DirectoryIterator class and does not require shell glob extensions.
Keep filenames and directory capitalization intact on case-sensitive systems.

## Import the database

1. In phpMyAdmin on MySQL 8.4, use an administrator account to create a
   **new, empty** database named `the_athenaeum` with collation
   `utf8mb4_unicode_ci`. If that database already exists, use a different
   empty database and substitute its name in the permissions and PHP settings.
2. Select the new database, choose **Import**, select
   `database/the_athenaeum.sql`, choose UTF-8 and SQL, then run the import
   once. The file creates tables in the selected database. It does not create
   or drop databases or overwrite existing tables. Do not also import
   `schema.sql`, `seed.sql` or run the historical migration.
3. Check for seven tables. Expect 2 roles, 7 categories, 12 books, and zero
   rows in users, reservations, loans and remember_tokens. All copies should
   be available and six should be featured. There is no preconfigured login.

## Application privileges

Create a dedicated MySQL account with a strong local password and no global
privileges. Use the host that matches the PHP connection. As the administrator,
open `database/permissions.sql`, replace every `APP_USER` and `APP_HOST` with
the account's exact MySQL user and host, and run the resulting SQL once.
The host identifies the connecting client in MySQL's account definition.
The template includes all baseline grants. Do not run it against a shared
or production account. Never supply the administrator's credentials to PHP.

The application reads all seven tables. Roles and categories are read-only.
The remaining grants restrict writes to the columns listed in the template.

| Table | Insert | Update |
|---|---|---|
| users | Registration fields | None |
| books | Catalogue fields | Catalogue fields and active status |
| reservations | Member, copy and reservation dates | Status and closing time |
| loans | Borrower, copy, reservation, issuer and dates | Return time and librarian |
| remember_tokens | User, selector, verifier hash and dates | Verifier hash only |

No DELETE, schema management or grant privileges are required at runtime.

## Private configuration

On a new installation, copy these files **only if the destination does not
already exist**. Keep the originals as blank templates.

| Copy from | Local destination |
|---|---|
| `config/database.local.example.php` | `config/database.local.php` |
| `config/registration.local.example.php` | `config/registration.local.php` |

1. In the database copy, set host, port, database name, charset, username and
   password. The defaults assume TCP on 127.0.0.1 port 3306, database
   the_athenaeum and utf8mb4. Supply a non-empty username and password.
2. In the registration copy, enter the official CW1 codes from the brief
   under the matching member and librarian keys. They must be distinct and
   have no surrounding whitespace. Never put the codes in JavaScript or HTML.
3. Each local PHP file must return its settings array without printing anything.
   Alternatively, it can return an array loaded from a private PHP file outside
   the document root. Keep local files, backups and secrets out of Git and ZIPs.
   Deny direct HTTP access to config and includes on a deployed web server.

## Start and verify

From the folder containing prototype, a local development server can be run with

```sh
php -S 127.0.0.1:8000 -t prototype
```

Open [the homepage](http://127.0.0.1:8000/) and check the catalogue. Register
one member and one librarian at `/auth/register.php` using distinct usernames
and email addresses. At `/auth/login.php`, sign in with the member email and
password, reserve a book and check `/member/index.php`. Sign out, then sign in
as the librarian and use Reservations and Loans at `/admin/index.php` to issue
and return the book. A signed-in user opening the other dashboard should
receive HTTP 403 and **Forbidden Action**. Sign out before switching accounts.

Use HTTPS outside loopback development. Secure cookies depend on PHP detecting
HTTPS. External fonts, icons and the optional consent-controlled map require
internet access. If account or catalogue services are unavailable, check the
PHP error log for configuration diagnostics. Keep display_errors off on a
deployed server. Check PHP syntax, file permissions, the database service and
grants before changing any data.

<p align="center">
  <img src="assets/images/branding/logo.png" width="325" alt="The Athenæum Public Library">
</p>

# The Athenæum

*Where every story belongs.*

The Athenæum is a public library management prototype developed for **CN5006 Web & Mobile Application Development, Coursework 1**. A visitor can discover a book, a member can reserve a physical copy, and a librarian can issue the copy and record its return. Each step updates availability across the catalogue and dashboards.

![Library reading room](assets/images/library/reading-room.png)

## Explore the library

| Visitor | What they can do |
| --- | --- |
| Public | Browse featured books, search by title, author or ISBN, filter by category and format, and find services, opening hours and directions. |
| Member | Review account details, reserve available copies, cancel personal reservations, check due dates and overdue loans, and review borrowing history. |
| Librarian | Review circulation statistics, search member records, add and edit books, deactivate or reactivate copies, process reservations, issue loans and record returns. |

A reservation holds one copy for **three days**. A librarian can fulfil it or issue an unreserved copy directly. Loans run for **14 days**. The application calculates overdue status from due and return dates. It locks the physical copy during circulation transactions to prevent competing requests from allocating it twice.

## Run locally

Use PHP 8.2 or newer with PDO MySQL, mbstring, ctype and working sessions, plus MySQL 8.4 with InnoDB. The application uses PHP, HTML, CSS and browser JavaScript without a package build step.

1. Create a **new, empty** MySQL database called `the_athenaeum` with collation `utf8mb4_unicode_ci`. Select it in phpMyAdmin and import [the consolidated SQL file](database/the_athenaeum.sql) once.
2. Create a dedicated MySQL account without global privileges. In a separate local copy of [the permissions template](database/permissions.sql), replace `APP_USER` and `APP_HOST` with the account's exact MySQL user and host. Apply the grants as an administrator. Keep the repository template unchanged.
3. Copy the following templates only if the corresponding local files do not exist. Enter the dedicated database account details and the two role-specific registration codes supplied in the CW1 brief. Keep the filled files private.

| Template | Local file |
| --- | --- |
| [Database settings](config/database.local.example.php) | `config/database.local.php` |
| [Registration codes](config/registration.local.example.php) | `config/registration.local.php` |

From the repository root, run the PHP development server on loopback.

```sh
php -S 127.0.0.1:8000 -t .
```

Open [the homepage](http://127.0.0.1:8000/). The catalogue starts with 12 available copies, six featured books and no user accounts. Register at [Create an account](http://127.0.0.1:8000/auth/register.php) and [sign in](http://127.0.0.1:8000/auth/login.php) with the registered email and password.

The website uses root-relative URLs. In a source checkout, the directory containing `index.php` is the document root. In the coursework package, use `prototype/` as the document root. See the [examiner configuration guide](notes/configuration.md) for the packaged layout, permissions and verification steps.

Use the built-in server for local development only. Keep Git metadata, SQL files, notes and private settings inaccessible over public HTTP.

## Database and access control

The [ER diagram](database/athenaeum-er-diagram.svg) describes seven InnoDB tables.

- Each account in `users` has one entry in `roles` and may have multiple entries in `remember_tokens`.
- `categories` groups `books`. Each book row represents one physical copy.
- `reservations` and `loans` connect members with copies. Each reservation can produce at most one loan. A loan can also be issued without a reservation. The loan records the issuing librarian and, on return, the receiving librarian.

PHP validates input on the server and uses PDO prepared statements, password hashing and verification, escaped output and CSRF tokens. JavaScript gives additional form feedback. Successful authentication regenerates the session ID. The application rechecks the account's active status and role on each authenticated request.

Members can access their own circulation records. A signed-in user visiting the other role's dashboard receives HTTP 403 with **Forbidden Action**. Optional Remember Me uses a rotating verifier stored as a hash, with a 30-day expiry. Sign Out revokes the associated saved sign-in and destroys the session.

## Interface and dependencies

Forest green, warm oatmeal and timber accents carry through the catalogue, forms and dashboards. CSS Grid, Flexbox and media queries adapt the layouts to smaller screens. The navigation supports keyboard focus and Escape. Visitors can change map consent from the footer.

- [Google Fonts](https://fonts.google.com/) supplies Newsreader and Inter.
- [Lucide](https://lucide.dev/) supplies interface icons via unpkg, version 0.468.0.
- [Leaflet](https://leafletjs.com/) 1.9.4 loads after map consent. Map tiles and data are credited to [OpenStreetMap contributors](https://www.openstreetmap.org/copyright). Directions open in Google Maps.
- The ER diagram references a Font Awesome stylesheet via cdnjs.

External resources require internet access. Book covers, library imagery and branding are stored locally under `assets/images/`. The embedded Content Credentials in `hero.png` and `reading-room.png` identify OpenAI / ChatGPT and mark the images as AI-generated. Source and redistribution information for the other library images and book covers is incomplete.

## Repository layout

```text
.
├── index.php, catalogue.php, book.php and public information pages
├── admin/       Librarian dashboard entry point
├── member/      Member dashboard entry point
├── auth/        Registration, Sign In and Sign Out
├── assets/      Stylesheets, JavaScript, covers and branding
├── config/      Shared settings, loaders and blank templates
├── database/    Sanitized SQL, permissions template and ER diagram
├── includes/    Shared views, authentication, catalogue and circulation logic
└── notes/       Examiner configuration guide
```

-- MySQL 8.4. Run as an administrator after importing the_athenaeum.sql.
-- Replace APP_USER and APP_HOST with an existing dedicated account and its
-- exact MySQL host. If renamed, replace the database identifier throughout.
-- This template contains no passwords and does not create accounts.

GRANT SELECT ON the_athenaeum.roles TO 'APP_USER'@'APP_HOST';
GRANT SELECT ON the_athenaeum.categories TO 'APP_USER'@'APP_HOST';

GRANT SELECT, INSERT (role_id, first_name, last_name, username, email, password_hash)
ON the_athenaeum.users TO 'APP_USER'@'APP_HOST';

GRANT SELECT,
    INSERT (category_id, title, author, isbn, publication_year, publisher, language,
            pages, format, description, image, featured),
    UPDATE (category_id, title, author, isbn, publication_year, publisher, language,
            pages, format, description, image, featured, is_active)
ON the_athenaeum.books TO 'APP_USER'@'APP_HOST';

GRANT SELECT, INSERT (user_id, book_id, reserved_at, expires_at),
    UPDATE (status, closed_at)
ON the_athenaeum.reservations TO 'APP_USER'@'APP_HOST';

GRANT SELECT, INSERT (user_id, book_id, reservation_id, issued_by, borrowed_at, due_at),
    UPDATE (returned_at, returned_by)
ON the_athenaeum.loans TO 'APP_USER'@'APP_HOST';

GRANT SELECT, INSERT (user_id, selector, token_hash, created_at, expires_at),
    UPDATE (token_hash)
ON the_athenaeum.remember_tokens TO 'APP_USER'@'APP_HOST';

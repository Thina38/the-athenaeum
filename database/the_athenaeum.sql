-- CN5006 CW1 | The Athenaeum | MySQL 8.4
-- Select a NEW, EMPTY database before importing this file once.
-- Only reference data and the public catalogue are included.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 01. ROLES
-- =========================================

CREATE TABLE roles (

    role_id INT UNSIGNED AUTO_INCREMENT,

    role_name VARCHAR(30) NOT NULL,

    PRIMARY KEY (role_id),

    CONSTRAINT uq_roles_name
        UNIQUE (role_name)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 02. CATEGORIES
-- =========================================

CREATE TABLE categories (

    category_id INT UNSIGNED AUTO_INCREMENT,

    category_name VARCHAR(100) NOT NULL,

    PRIMARY KEY (category_id),

    CONSTRAINT uq_categories_name
        UNIQUE (category_name)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 03. USERS
-- =========================================

CREATE TABLE users (

    user_id INT UNSIGNED AUTO_INCREMENT,

    role_id INT UNSIGNED NOT NULL,

    first_name VARCHAR(100) NOT NULL,

    last_name VARCHAR(100) NOT NULL,

    username VARCHAR(50) NOT NULL,

    email VARCHAR(254) NOT NULL,

    password_hash VARCHAR(255) NOT NULL,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),

    CONSTRAINT uq_users_username
        UNIQUE (username),

    CONSTRAINT uq_users_email
        UNIQUE (email),

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id)
        REFERENCES roles (role_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT chk_users_active
        CHECK (is_active IN (0, 1))

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 04. BOOKS
-- Each record represents one physical copy
-- =========================================

CREATE TABLE books (

    book_id INT UNSIGNED AUTO_INCREMENT,

    category_id INT UNSIGNED NOT NULL,

    title VARCHAR(255) NOT NULL,

    author VARCHAR(255) NOT NULL,

    isbn VARCHAR(20) DEFAULT NULL,

    publication_year SMALLINT UNSIGNED DEFAULT NULL,

    publisher VARCHAR(150) DEFAULT NULL,

    language VARCHAR(50) NOT NULL DEFAULT 'English',

    pages INT UNSIGNED DEFAULT NULL,

    format VARCHAR(50) NOT NULL DEFAULT 'Book',

    description TEXT,

    image VARCHAR(255) NOT NULL,

    featured BOOLEAN NOT NULL DEFAULT FALSE,

    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (book_id),

    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id)
        REFERENCES categories (category_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT chk_books_pages
        CHECK (pages IS NULL OR pages > 0),

    CONSTRAINT chk_books_year
        CHECK (
            publication_year IS NULL
            OR publication_year BETWEEN 1 AND 9999
        ),

    CONSTRAINT chk_books_featured
        CHECK (featured IN (0, 1)),

    CONSTRAINT chk_books_active
        CHECK (is_active IN (0, 1)),

    INDEX idx_books_title (title),

    INDEX idx_books_author (author),

    INDEX idx_books_isbn (isbn),

    INDEX idx_books_catalogue (is_active, category_id)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 05. RESERVATIONS
-- =========================================

CREATE TABLE reservations (

    reservation_id INT UNSIGNED AUTO_INCREMENT,

    user_id INT UNSIGNED NOT NULL,

    book_id INT UNSIGNED NOT NULL,

    reserved_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    expires_at DATETIME NOT NULL,

    status ENUM(
        'active',
        'fulfilled',
        'cancelled',
        'expired'
    ) NOT NULL DEFAULT 'active',

    closed_at DATETIME DEFAULT NULL,

    PRIMARY KEY (reservation_id),

    CONSTRAINT fk_reservations_user
        FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_reservations_book
        FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT chk_reservation_expiry
        CHECK (expires_at > reserved_at),

    CONSTRAINT chk_reservation_closed_date
        CHECK (
            closed_at IS NULL
            OR closed_at >= reserved_at
        ),

    CONSTRAINT chk_reservation_status
        CHECK (
            (status = 'active' AND closed_at IS NULL)
            OR
            (status <> 'active' AND closed_at IS NOT NULL)
        ),

    INDEX idx_reservations_availability
        (book_id, status, expires_at),

    INDEX idx_reservations_member
        (user_id, status)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 06. REMEMBER TOKENS
-- =========================================

CREATE TABLE remember_tokens (

    token_id INT UNSIGNED AUTO_INCREMENT,

    user_id INT UNSIGNED NOT NULL,

    selector CHAR(32)
        CHARACTER SET ascii
        COLLATE ascii_bin
        NOT NULL,

    token_hash CHAR(64)
        CHARACTER SET ascii
        COLLATE ascii_bin
        NOT NULL,

    created_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    expires_at DATETIME NOT NULL,

    PRIMARY KEY (token_id),

    CONSTRAINT uq_remember_selector
        UNIQUE (selector),

    CONSTRAINT fk_remember_user
        FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,

    CONSTRAINT chk_remember_expiry
        CHECK (expires_at > created_at),

    INDEX idx_remember_expiry (expires_at)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- 07. LOANS
-- =========================================

CREATE TABLE loans (

    loan_id INT UNSIGNED AUTO_INCREMENT,

    user_id INT UNSIGNED NOT NULL,

    book_id INT UNSIGNED NOT NULL,

    reservation_id INT UNSIGNED DEFAULT NULL,

    issued_by INT UNSIGNED NOT NULL,

    borrowed_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    due_at DATETIME NOT NULL,

    returned_at DATETIME DEFAULT NULL,

    returned_by INT UNSIGNED DEFAULT NULL,

    PRIMARY KEY (loan_id),

    CONSTRAINT uq_loans_reservation
        UNIQUE (reservation_id),

    CONSTRAINT fk_loans_user
        FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_loans_book
        FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_loans_reservation
        FOREIGN KEY (reservation_id)
        REFERENCES reservations (reservation_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_loans_issued_by
        FOREIGN KEY (issued_by)
        REFERENCES users (user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_loans_returned_by
        FOREIGN KEY (returned_by)
        REFERENCES users (user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT chk_loans_due_date
        CHECK (due_at > borrowed_at),

    CONSTRAINT chk_loans_return_date
        CHECK (
            returned_at IS NULL
            OR returned_at >= borrowed_at
        ),

    INDEX idx_loans_availability
        (book_id, returned_at),

    INDEX idx_loans_overdue
        (returned_at, due_at),

    INDEX idx_loans_member
        (user_id, returned_at)

) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Initial catalogue and reference data
START TRANSACTION;

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
    (1, 'member'),
    (2, 'librarian');

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
    (1, 'Dark Romance'),
    (2, 'Fantasy'),
    (3, 'Literary Fiction'),
    (4, 'Manga'),
    (5, 'Mystery'),
    (6, 'Self-Development'),
    (7, 'Thriller');

INSERT INTO `books` (`book_id`, `category_id`, `title`, `author`, `isbn`, `publication_year`, `publisher`, `language`, `pages`, `format`, `description`, `image`, `featured`, `is_active`, `created_at`, `updated_at`) VALUES
    (1, 1, 'Lights Out', 'Navessa Allen', '9781638932239', 2024, 'Slowburn', 'English', 416, 'Book', 'A trauma nurse becomes fascinated by a mysterious masked man online. As their lives become intertwined, playful obsession gives way to unexpected danger and complicated feelings.', 'lights-out.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (2, 1, 'Little Stranger', 'Leigh Rivers', '9781739433062', 2023, 'Leigh Rivers', 'English', 266, 'Book', 'A dark psychological romance following Malachi and Olivia as betrayal, revenge and forbidden attachment bring their troubled past back into their lives.', 'little-stranger.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (3, 6, 'The 5 AM Club', 'Robin Sharma', '9781443456623', 2018, 'HarperCollins', 'English', 314, 'Book', 'An inspirational guide to personal growth, productivity and self-discipline through intentional morning routines and the development of meaningful daily habits.', 'the-5am-club.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (4, 2, 'Fourth Wing', 'Rebecca Yarros', '9781649374042', 2023, 'Red Tower Books', 'English', 512, 'Book', 'Violet Sorrengail enters a ruthless military academy where aspiring dragon riders must survive deadly trials, dangerous rivalries and secrets that threaten their entire kingdom.', 'fourth-wing.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-20 04:48:49'),
    (5, 4, 'Witch Hat Atelier, Vol. 2', 'Kamome Shirahama', '9781632368041', 2019, 'Kodansha Comics', 'English', 192, 'Book', 'Coco continues her magical apprenticeship under Qifrey. An unexpected encounter with a mysterious witch places her and her fellow apprentices in a dangerous situation that tests their growing abilities.', 'witch-hat-atelier-2.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (6, 4, 'Jujutsu Kaisen, Vol. 29', 'Gege Akutami', '9781974762019', 2026, 'VIZ Media', 'English', 192, 'Book', 'As the battle against Sukuna reaches a critical stage, Yuji Itadori and his allies push their abilities to the limit in a desperate struggle against the King of Curses.', 'jujutsu-kaisen-volume-29.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (7, 1, 'God of Malice', 'Rina Kent', '9781804955871', 2024, 'Penguin', 'English', 576, 'Book', 'Glyndon King encounters the dangerously manipulative Killian Carson. Their complicated connection unfolds against a backdrop of university rivalries, family conflicts and unsettling secrets.', 'god-of-malice.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (8, 1, 'Haunting Adeline', 'H. D. Carlton', '9781638932468', 2024, 'Slowburn', 'English', 624, 'Book', 'An author moves into an inherited Gothic manor and discovers disturbing family secrets while becoming the target of an obsessive stalker. A dark romance exploring obsession, danger and moral ambiguity.', 'haunting-adeline.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (9, 7, 'Wild Animal', 'Joël Dicker', '9781529447828', 2025, 'Quercus', 'English', 416, 'Book', 'A planned jewellery robbery in Geneva becomes connected to the seemingly perfect lives of a wealthy couple. Hidden identities, dangerous obsessions and unexpected revelations threaten to destroy everything.', 'wild-animal.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (10, 5, 'The Word Is Murder', 'Anthony Horowitz', '9781784757236', 2023, 'Arrow', 'English', 400, 'Book', 'When a woman is murdered shortly after arranging her own funeral, detective Daniel Hawthorne and writer Anthony Horowitz investigate a puzzling case filled with deception and unexpected twists.', 'the-word-is-murder.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (11, 7, 'The Husband', 'Dean Koontz', '9780345533333', 2012, 'Bantam', 'English', 464, 'Book', 'An ordinary gardener receives a terrifying phone call revealing that his wife has been kidnapped. With only sixty hours to save her, he is drawn into a dangerous world of betrayal and impossible choices.', 'the-husband.jpg', 0, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53'),
    (12, 3, 'The Goodbye Process', 'Mary Jones', '9781958506622', 2024, 'Zibby Books', 'English', 240, 'Book', 'A collection of short stories exploring grief, love, loss and the complicated experience of letting go. Through intimate and sometimes surreal narratives, the collection examines the many ways people experience endings.', 'the-goodbye-process.jpg', 1, 1, '2026-12-16 11:52:53', '2026-12-16 11:52:53');

COMMIT;

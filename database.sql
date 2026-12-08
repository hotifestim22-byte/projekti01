CREATE DATABASE IF NOT EXISTS restaurant_menu
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE restaurant_menu;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    price DECIMAL(8,2) NOT NULL,
    image_url VARCHAR(500) NOT NULL DEFAULT '',
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE menu_items;
TRUNCATE TABLE categories;
TRUNCATE TABLE admins;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO categories (name) VALUES
    ('Pjata kryesore'),
    ('Pije'),
    ('Ëmbëlsira')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Speca me djathë', 'Speca të freskët të mbushur me djathë dhe erëza.', 6.50
FROM categories WHERE name = 'Pjata kryesore';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Pile pulaje me perime', 'Pulë e pjekur me perime sezonale dhe salcë të butë.', 8.90
FROM categories WHERE name = 'Pjata kryesore';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Pasta Carbonara', 'Pasta me salcë kremi, prosciutto dhe djathë të grirë.', 7.50
FROM categories WHERE name = 'Pjata kryesore';

INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Limonatë freskuese', 'Limonadë e bërë me limonë të freskëta dhe mente.', 2.50
FROM categories WHERE name = 'Pije';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Coca-Cola', 'Pije të ftohtë në shishe.', 2.00
FROM categories WHERE name = 'Pije';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Kafe espresso', 'Espresso i fortë dhe aromatik.', 1.80
FROM categories WHERE name = 'Pije';

INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Tiramisu', 'Ëmbëlsirë klasike me mascarpone dhe kafe.', 4.50
FROM categories WHERE name = 'Ëmbëlsira';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Cheesecake', 'Cheesecake me bazë biscote dhe salcë frutash.', 4.80
FROM categories WHERE name = 'Ëmbëlsira';
INSERT INTO menu_items (category_id, name, description, price)
SELECT id, 'Akullore', 'Akullore me çerezi dhe fruta.', 3.50
FROM categories WHERE name = 'Ëmbëlsira';

UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=80' WHERE name = 'Speca me djathë';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=80' WHERE name = 'Pile pulaje me perime';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=80' WHERE name = 'Pasta Carbonara';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?auto=format&fit=crop&w=900&q=80' WHERE name = 'Limonatë freskuese';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=900&q=80' WHERE name = 'Coca-Cola';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80' WHERE name = 'Kafe espresso';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=900&q=80' WHERE name = 'Tiramisu';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=80' WHERE name = 'Cheesecake';
UPDATE menu_items SET image_url = 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=900&q=80' WHERE name = 'Akullore';

INSERT INTO admins (username, password_hash)
VALUES (
    'admin',
    '$2y$10$qkEWsw6UvowuT21MI8XaV.WeRBl9z/our9LdQa.KDASPF08LS4Zge'
)
ON DUPLICATE KEY UPDATE username = VALUES(username);

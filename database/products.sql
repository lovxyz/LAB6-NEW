-- LAB6 application schema and seed data
-- Import into the LAB6 Aiven database's defaultdb database.
-- Administrator credentials are seeded by the application migration using
-- Render environment variables ADMIN_USER and ADMIN_PASSWORD.

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','moderator','user') NOT NULL DEFAULT 'user',
  is_active TINYINT UNSIGNED NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY username_unique (username),
  KEY email_idx (email),
  KEY role_idx (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS refresh_tokens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  token TEXT NOT NULL,
  expires_at DATETIME NOT NULL,
  jti TEXT NOT NULL,
  PRIMARY KEY (id),
  KEY user_id_idx (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (product_name, description, price, quantity)
SELECT 'Wireless Mouse', 'Ergonomic wireless mouse', 29.99, 45
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name = 'Wireless Mouse');

INSERT INTO products (product_name, description, price, quantity)
SELECT 'Mechanical Keyboard', 'Compact RGB mechanical keyboard', 89.50, 20
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name = 'Mechanical Keyboard');

INSERT INTO products (product_name, description, price, quantity)
SELECT 'USB-C Hub', 'Seven-port USB-C adapter', 49.00, 32
WHERE NOT EXISTS (SELECT 1 FROM products WHERE product_name = 'USB-C Hub');

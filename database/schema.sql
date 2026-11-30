CREATE TABLE IF NOT EXISTS products (
  id INT NOT NULL AUTO_INCREMENT,
  product_name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

INSERT INTO products (product_name, description, price, quantity) VALUES
('Wireless Mouse', 'Ergonomic wireless mouse', 29.99, 45),
('Mechanical Keyboard', 'Compact RGB mechanical keyboard', 89.50, 20),
('USB-C Hub', 'Seven-port USB-C adapter', 49.00, 32);

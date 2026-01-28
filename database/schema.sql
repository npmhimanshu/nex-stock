-- Create database first (optional):
-- CREATE DATABASE stock_mate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE stock_mate;

SET sql_mode = 'STRICT_ALL_TABLES';

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    category_id INT UNSIGNED NULL,
    unit VARCHAR(20) DEFAULT 'pcs',
    cost_price DECIMAL(10,2) DEFAULT 0.00,
    sell_price DECIMAL(10,2) DEFAULT 0.00,
    min_qty INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE suppliers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(64) NULL,
  address TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Movement types: +1 = in (receive/purchase), -1 = out (issue/sale)
CREATE TABLE stock_movements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_id INT UNSIGNED NOT NULL,
  qty INT NOT NULL,
  unit_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  movement_type TINYINT NOT NULL, -- 1 or -1
  ref_type VARCHAR(32) NOT NULL,  -- 'purchase' or 'sale'
  ref_id INT UNSIGNED NULL,       -- reference to external doc if you add later
  supplier_id INT UNSIGNED NULL,  -- for purchases
  customer VARCHAR(190) NULL,     -- for sales (simple)
  notes VARCHAR(255) NULL,
  moved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sm_item FOREIGN KEY(item_id) REFERENCES items(id) ON DELETE CASCADE,
  CONSTRAINT fk_sm_supplier FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
  CHECK (movement_type IN (-1, 1))
) ENGINE=InnoDB;

-- Quick view: current on-hand stock per item
-- SELECT i.id, i.sku, i.name,
--        COALESCE(SUM(sm.qty * sm.movement_type),0) AS on_hand
-- FROM items i
-- LEFT JOIN stock_movements sm ON sm.item_id = i.id
-- GROUP BY i.id, i.sku, i.name
-- ORDER BY i.name;
-- Purchase of 100 units of item 5 at $10 each


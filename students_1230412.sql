USE web1230412_souvenirStore;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id BIGINT(10) UNSIGNED NOT NULL PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mobile VARCHAR(20) NOT NULL,
    date_of_birth DATE NOT NULL,
    flat_unit VARCHAR(20),
    street VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    postal_code VARCHAR(6) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Customer','Employee') NOT NULL DEFAULT 'Customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 0,
    rating DECIMAL(2,1) NOT NULL DEFAULT 5.0,
    photo1 VARCHAR(100),
    photo2 VARCHAR(100),
    photo3 VARCHAR(100),
    defaultPhoto VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    order_id BIGINT(10) UNSIGNED NOT NULL PRIMARY KEY,
    user_id BIGINT(10) UNSIGNED NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT(10) UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert sample users with CORRECT password hashes
-- Ahmad Khalil: password = customer123
-- Samar Hussein: password = customer123
-- Mona Fares: password = employee123
INSERT INTO users (user_id, first_name, last_name, email, mobile, date_of_birth, flat_unit, street, city, country, postal_code, password_hash, role) VALUES
(1000000001, 'Ahmad', 'Khalil', 'ahmad.khalil@email.com', '+970-59-123-4567', '1995-03-15', '4B', 'Star Street', 'Bethlehem', 'Palestine', '009700', '$2b$10$7wqbFTRGZ.iAevLnFvg4.O5Y/JYvrxp9UaKwZLa8vAHrzoKBQFhSS', 'Customer'),
(1000000002, 'Samar', 'Hussein', 'samar.hussein@email.com', '+970-59-987-6543', '1990-07-22', '12', 'Main Street', 'Ramallah', 'Palestine', '009700', '$2b$10$7wqbFTRGZ.iAevLnFvg4.O5Y/JYvrxp9UaKwZLa8vAHrzoKBQFhSS', 'Customer'),
(2000000001, 'Mona', 'Fares', 'mona.fares@kanaan.ps', '+970-2-274-0001', '1985-11-08', '1', 'Manager Avenue', 'Bethlehem', 'Palestine', '009700', '$2b$10$yrLTq/p7Exr/L2D3eGM3reQuOnlbPdceBk4iCf1334WqCIVoqsq/q', 'Employee');

-- Insert sample products with updated image filenames
INSERT INTO products (product_name, category, description, price, quantity, rating, photo1, photo2, photo3, defaultPhoto) VALUES
('Hand-Embroidered Tatreez Pillow Cover', 'Textiles', 'Tatreez is the ancient art of Palestinian embroidery, recognized by UNESCO as an intangible cultural heritage. This stunning pillow cover is meticulously hand-stitched by skilled women artisans using traditional cross-stitch techniques. The vibrant red and black threads woven onto unbleached cotton tell a story of resilience, identity, and the deep connection to the land.', 55.00, 20, 4.9, '1_1.jpeg', '1_2.jpeg', '1_3.jpeg', '1_1.jpeg'),
('Traditional Nabulsi Olive Oil Soap Set', 'Beauty', 'Renowned across the Middle East for centuries, Nabulsi soap is a testament to natural, sustainable skincare. Produced in the historic soap factories of Nablus, this soap is made from only three primary ingredients: pure virgin Palestinian olive oil, water, and an alkaline sodium compound.', 18.00, 35, 5.0, '2_1.jpeg', '2_2.jpeg', '2_3.jpeg', '2_1.jpeg'),
('Palestinian Kufiya (Keffiyeh)', 'Accessories', 'The iconic Palestinian kufiya, also known as keffiyeh, is a timeless symbol of Palestinian identity and resilience. Woven from 100% cotton in the historic Al-Khalil (Hebron) workshop, this black-and-white patterned scarf features the traditional fishnet design representing the fishing nets of the Palestinian coastal towns.', 25.00, 50, 4.8, '3_1.jpeg', '3_2.jpeg', '3_3.jpeg', '3_1.jpeg'),
('Hand-Painted Ceramic Plate', 'Pottery', 'Each ceramic plate is lovingly hand-painted by artisans in Bethlehem, featuring traditional Palestinian motifs inspired by the rich geometric patterns found in ancient churches and mosques. The intricate designs use natural mineral pigments that are permanently fused into the glaze through high-temperature firing.', 42.00, 15, 4.7, '4_1.jpeg', '4_2.jpeg', '4_3.jpeg', '4_1.jpeg'),
('Olive Wood Rosary and Cross', 'Religious', 'Hand-carved from centuries-old olive wood trees in Bethlehem, this rosary and cross set represents one of the oldest Christian craft traditions in the Holy Land. Each bead is carefully shaped and polished to bring out the natural grain patterns unique to Palestinian olive wood.', 35.00, 25, 4.9, '5_1.jpeg', '5_2.jpeg', '5_3.jpeg', '5_1.jpeg'),
('Embroidered Palestinian Tote Bag', 'Bags', 'A practical and beautiful accessory that carries a message of cultural pride. This sturdy canvas tote bag features authentic Palestinian tatreez embroidery on both sides, with patterns unique to the Bethlehem region. Perfect for daily use, shopping, or as a meaningful gift.', 30.00, 18, 4.6, '6_1.jpeg', '6_2.jpeg', '6_3.jpeg', '6_1.jpeg'),
('Dead Sea Mud and Salt Gift Set', 'Beauty', 'Experience the therapeutic wonders of the Dead Sea with this luxurious gift set. Containing pure Dead Sea mud, mineral bath salts, and nourishing mud soap, all harvested and processed near the lowest point on Earth. Rich in magnesium, calcium, and potassium.', 48.00, 22, 4.8, '7_1.jpeg', '7_2.jpeg', '7_3.jpeg', '7_1.jpeg'),
('Hand-Woven Wool Rug (Small)', 'Textiles', 'This small hand-woven wool rug showcases the traditional weaving techniques passed down through generations of Palestinian women. Made from 100% natural wool dyed with traditional plant-based colors, each rug takes approximately two weeks to complete on a wooden loom.', 120.00, 8, 4.9, '8_1.jpeg', '8_2.jpeg', '8_3.jpeg', '8_1.jpeg'),
('Mother of Pearl Jewelry Box', 'Home Decor', 'An exquisite jewelry box inlaid with mother of pearl using the traditional Palestinian craft technique known as "taracea." Each piece is meticulously hand-cut and arranged in geometric floral patterns on a walnut wood base, then sealed with a natural lacquer finish.', 85.00, 12, 4.7, '9_1.jpeg', '9_2.jpeg', '9_3.jpeg', '9_1.jpeg'),
('Palestinian Zaatar and Olive Oil Gift Set', 'Food', 'A culinary journey through Palestine with this authentic gift set. Includes hand-mixed zaatar (thyme, sesame, sumac), premium extra virgin olive oil from Nablus olive groves, and a handcrafted ceramic dipping bowl. A taste of Palestinian hospitality.', 38.00, 40, 4.8, '10_1.jpeg', '10_2.jpeg', '10_3.jpeg', '10_1.jpeg');
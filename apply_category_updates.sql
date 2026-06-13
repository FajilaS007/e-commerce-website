-- apply_category_updates.sql
-- Set placeholder where images are missing
UPDATE products
SET image = 'https://via.placeholder.com/400x300?text=Product+Image'
WHERE image = '' OR image IS NULL;

-- Assign products to categories by name
UPDATE products p
JOIN categories c ON c.name = 'Fruits'
SET p.category_id = c.id
WHERE p.name IN ('Organic Apple Bundle','Fresh Berry Mix','Sweet Mango Pack');

UPDATE products p
JOIN categories c ON c.name = 'Vegetables'
SET p.category_id = c.id
WHERE p.name IN ('Organic Carrot Bundle','Green Veggie Box','Ragi Flour Pack');

UPDATE products p
JOIN categories c ON c.name = 'Beauty Products'
SET p.category_id = c.id
WHERE p.name IN ('Hydrating Face Serum','Herbal Body Lotion','Organic Shampoo');

UPDATE products p
JOIN categories c ON c.name = 'Oils'
SET p.category_id = c.id
WHERE p.name IN ('Cold-Pressed Sesame Oil','Organic Coconut Oil','Mustard Oil Bottle');

UPDATE products p
JOIN categories c ON c.name = 'Fresh Juices'
SET p.category_id = c.id
WHERE p.name IN ('Aloe Vera Juice','Orange Juice Pack','Sugarcane Juice');

UPDATE products p
JOIN categories c ON c.name = 'Herbal Items'
SET p.category_id = c.id
WHERE p.name IN ('Tulsi Herbal Tea','Ginger Herbal Blend','Ashwagandha Powder');

-- Verification query
-- SELECT p.id, p.name AS product, c.name AS category, p.image
-- FROM products p
-- LEFT JOIN categories c ON p.category_id = c.id
-- ORDER BY c.name, p.name;

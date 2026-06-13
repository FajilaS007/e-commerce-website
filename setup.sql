CREATE DATABASE IF NOT EXISTS organic_mart DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE organic_mart;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(300) NOT NULL,
  category_id INT DEFAULT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Fruits'),
('Vegetables'),
('Beauty Products'),
('Oils'),
('Fresh Juices'),
('Herbal Items');

INSERT INTO products (name, description, price, image, category_id) VALUES
('Organic Apple Bundle', 'Crisp organic apples full of fiber and flavor.', 180.00, 'https://images.unsplash.com/photo-1515030230541-33f7eb1d4cfd?w=400&h=300&fit=crop', 1),
('Fresh Berry Mix', 'Vitamin-packed organic berries for smoothies and snacks.', 220.00, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=300&fit=crop', 1),
('Sweet Mango Pack', 'Juicy organic mangoes with natural sweetness.', 150.00, 'https://images.unsplash.com/photo-1615196341997-7a8f686ce8e7?w=400&h=300&fit=crop', 1),
('Organic Carrot Bundle', 'Crunchy organic carrots rich in vitamins.', 85.00, 'https://images.unsplash.com/photo-1547516508-1f0a2ee9b4a0?w=400&h=300&fit=crop', 2),
('Green Veggie Box', 'Fresh leafy greens and vegetables delivered from the farm.', 140.00, 'https://images.unsplash.com/photo-1506801310323-534be5e7f0e4?w=400&h=300&fit=crop', 2),
('Ragi Flour Pack', 'Nutritious ragi flour for healthy rotis and porridge.', 140.00, 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?w=400&h=300&fit=crop', 2),
('Hydrating Face Serum', 'Natural face serum for glowing skin.', 260.00, 'https://images.unsplash.com/photo-1516594798947-70e48c92a3d8?w=400&h=300&fit=crop', 3),
('Herbal Body Lotion', 'Organic lotion for soft, nourished skin.', 190.00, 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400&h=300&fit=crop', 3),
('Organic Shampoo', 'Plant-based shampoo for healthy hair.', 210.00, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=300&fit=crop', 3),
('Cold-Pressed Sesame Oil', 'Premium sesame oil rich in nutrients and flavor.', 260.00, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=300&fit=crop', 4),
('Organic Coconut Oil', 'Pure coconut oil for cooking and beauty care.', 380.00, 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400&h=300&fit=crop', 4),
('Mustard Oil Bottle', 'Cold-pressed mustard oil for traditional cooking.', 220.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop', 4),
('Aloe Vera Juice', 'Refreshing aloe vera juice for hydration and digestion.', 180.00, 'https://images.unsplash.com/photo-1510627498534-cf7e9002facc?w=400&h=300&fit=crop', 5),
('Orange Juice Pack', 'Fresh organic orange juice with natural vitamin C.', 160.00, 'https://images.unsplash.com/photo-1506807803488-8eafc153c3f2?w=400&h=300&fit=crop', 5),
('Sugarcane Juice', 'Sweet and cooling sugarcane juice for refreshment.', 120.00, 'https://images.unsplash.com/photo-1506801310323-534be5e7f0e4?w=400&h=300&fit=crop', 5),
('Tulsi Herbal Tea', 'Soothing tulsi tea made from organic leaves.', 140.00, 'https://images.unsplash.com/photo-1516594798947-70e48c92a3d8?w=400&h=300&fit=crop', 6),
('Ginger Herbal Blend', 'Warm ginger herbal tea for digestion and comfort.', 130.00, 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=400&h=300&fit=crop', 6),
('Ashwagandha Powder', 'Organic ashwagandha powder for natural wellness.', 220.00, 'https://images.unsplash.com/photo-1517502166878-35c93a0072bb?w=400&h=300&fit=crop', 6);

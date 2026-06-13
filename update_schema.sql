USE organic_mart;

-- Add ratings to products
ALTER TABLE products ADD COLUMN IF NOT EXISTS rating DECIMAL(2,1) DEFAULT 4.5;
ALTER TABLE products ADD COLUMN IF NOT EXISTS reviews_count INT DEFAULT 15;

-- Create newsletter_subscribers table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Set random ratings for existing products to make it look realistic
UPDATE products SET rating = 4.0 + (RAND() * 1.0), reviews_count = FLOOR(10 + (RAND() * 100));

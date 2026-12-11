CREATE DATABASE IF NOT EXISTS glowe_beauty CHARACTER SET utf8mb4;
USE glowe_beauty;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  description VARCHAR(255) NOT NULL,
  image VARCHAR(100) NOT NULL,
  featured TINYINT(1) DEFAULT 0
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, price, description, image, featured) VALUES
('Velvet Matte Lipstick', 'Makeup', 18.50, 'Long-lasting matte color with a soft velvet finish.', 'lipstick.jpg', 1),
('Acti-Glow Radiance Serum', 'Skincare', 32.00, 'Anti-aging serum that hydrates, lightens and lifts for all skin types.', 'serum.jpg', 1),
('Gris Dior Perfume', 'Fragrance', 45.00, 'An elegant, long-lasting fragrance in a classic Paris bottle.', 'perfume.jpg', 1),
('Luminous Compact Powder', 'Makeup', 22.00, 'Silky pressed powder with a built-in mirror that sets makeup all day.', 'compact.jpg', 0),
('Moisturizing Cream', 'Skincare', 27.50, 'Rich 24-hour moisturizing cream with 3 essential ceramides.', 'cream.jpg', 0),
('Best-Selling Brush Set', 'Tools', 24.00, '10 soft brushes plus a beauty bag for seamless blending from face to eye.', 'brush.jpg', 0),
('Rosy Glow Blush', 'Makeup', 29.00, 'Silky blush in flattering pink shades for a fresh natural flush.', 'blush.jpg', 0),
('3D Volume Mascara', 'Makeup', 14.00, 'Black mascara that lifts and thickens lashes for a dramatic look.', 'mascara.jpg', 0),
('Hair Growth Care Set', 'Haircare', 35.00, 'Shampoo, conditioner and ampoules that recharge roots of weak, falling hair.', 'haircare.jpg', 0),
('Centella Travel Kit', 'Skincare', 38.00, 'Five mini centella products: ampoule, toner, cleansing oil, cream and foam.', 'kit.jpg', 0);

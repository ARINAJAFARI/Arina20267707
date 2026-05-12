-- ایجاد دیتابیس
CREATE DATABASE IF NOT EXISTS avineh;
USE avineh;

-- جدول کاربران
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(11),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول محصولات
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('jewelry', 'gold', 'silver') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255) DEFAULT 'placeholder.jpg',
    description TEXT,
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول سبد خرید
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- جدول سفارشات
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    shipping_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- جدول آیتم‌های سفارش
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- درج 15 محصول نمونه (5 محصول برای هر دسته)
INSERT INTO products (name, category, price, image_path, description) VALUES
-- زیورآلات
('گردنبند مروارید', 'jewelry', 850000, '1.jpg', 'گردنبند مروارید طبیعی با طراحی کلاسیک'),
('دستبند نقره‌کاری', 'jewelry', 450000, '2.jpg', 'دستبند نقره با سنگ‌های زینتی'),
('گوشواره طلای سفید', 'jewelry', 320000, '3.jpg', 'گوشواره طلای سفید 18 عیار'),
('انگشتر الماس', 'jewelry', 1200000, '4.jpg', 'انگشتر طلا با الماس طبیعی'),
('پابند نقره', 'jewelry', 280000, '5.jpg', 'پابند نقره دست‌ساز'),

-- طلاها
('دستبند طلای 24 عیار', 'gold', 8500000, '6.jpg', 'دستبند طلای خالص 24 عیار'),
('گردنبند طلا عروس', 'gold', 12500000, '7.jpg', 'گردنبند طلای عروس با طراحی مدرن'),
('انگشتر طلای ساده', 'gold', 3200000, '8.jpg', 'انگشتر طلای 18 عیار ساده'),
('سرویس طلای کامل', 'gold', 25000000, '9.jpg', 'سرویس کامل طلا شامل گوشواره و گردنبند'),
('پلاک طلا اسم‌نویس', 'gold', 1800000, '10.jpg', 'پلاک طلا با قابلیت حک اسم'),

-- نقره‌جات
('ست نقره کامل', 'silver', 1950000, '11.jpg', 'ست کامل نقره شامل گوشواره و گردنبند'),
('دستبند نقره مردانه', 'silver', 850000, '12.jpg', 'دستبند نقره برای آقایان'),
('گوشواره نقره گل‌برگ', 'silver', 420000, '13.jpg', 'گوشواره نقره با طراحی گل‌برگ'),
('انگشتر نقره عقیق', 'silver', 680000, '14.jpg', 'انگشتر نقره با سنگ عقیق طبیعی'),
('آویز نقره ماه', 'silver', 350000, '15.jpg', 'آویز نقره به شکل ماه');
-- جدول لاگ فعالیت‌های کاربر
CREATE TABLE IF NOT EXISTS user_activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    page_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول کلیدهای API
CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    api_key VARCHAR(64) UNIQUE NOT NULL,
    description VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_used TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول لاگ‌های امنیتی
CREATE TABLE IF NOT EXISTS security_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    error_type VARCHAR(100) NOT NULL,
    details TEXT,
    severity ENUM('LOW', 'MEDIUM', 'HIGH', 'CRITICAL') DEFAULT 'MEDIUM',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- اضافه کردن ستون‌های امنیتی به جدول users
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS is_admin BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS login_attempts INT DEFAULT 0,
ADD COLUMN IF NOT EXISTS last_failed_login TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS is_locked BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS lock_until TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS email_verified BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS verification_token VARCHAR(64) NULL,
ADD COLUMN IF NOT EXISTS token_expiry TIMESTAMP NULL;

-- ایجاد کاربر ادمین اولیه (اختیاری)
INSERT INTO users (username, email, password, is_admin) 
VALUES ('admin', 'admin@avineh.com', '$2y$12$YourHashedPasswordHere', TRUE);
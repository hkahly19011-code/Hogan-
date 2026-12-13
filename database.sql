-- قاعدة بيانات متجر حقيبتي (Bag Store)
-- أنشئ قاعدة البيانات من لوحة الاستضافة، ثم استورد هذا الملف داخلها من phpMyAdmin.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(20) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_products_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NULL,
    product_name VARCHAR(120) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_order_requests_created_at (created_at),
    CONSTRAINT fk_order_requests_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- تثبيت أرقام المنتجات يجعل إعادة استيراد الملف لا تنشئ منتجات مكررة.
INSERT INTO products (id, name, category, price, description, image) VALUES
(1, 'شنطة سفر كبيرة 60 لتر', 'travel', 950.00, 'شنطة سفر قماش مقاوم للماء، بعجل وسوستة مزدوجة وجيوب جانبية.', 'p1.png'),
(2, 'شنطة سفر دافل رياضية', 'travel', 620.00, 'خفيفة وواسعة، مناسبة للرحلات القصيرة والجيم.', 'p2.png'),
(3, 'ترولي كابين 20 بوصة', 'trolley', 1450.00, 'ترولي بلاستيك صلب بقفل أمان وعجل 360 درجة، مقاس مناسب للطائرة.', 'p3.png'),
(4, 'ترولي كبير 28 بوصة', 'trolley', 2200.00, 'ترولي واسع للسفر الطويل بقفل TSA ومقبض قابل للتعديل.', 'p4.png'),
(5, 'شنطة ظهر مدرسية', 'backpack', 480.00, 'بطانة مبطنة للظهر وجيب للّاب توب وجيوب جانبية للزجاجة.', 'p5.png'),
(6, 'شنطة ظهر لاب توب 15.6', 'backpack', 760.00, 'مقاومة للماء بمنفذ USB خارجي لشحن الموبايل.', 'p6.png'),
(7, 'شنطة كروس جلد', 'crossbody', 390.00, 'كروس أنيقة بجلد صناعي وحزام قابل للضبط.', 'p7.png'),
(8, 'شنطة كروس عملية', 'crossbody', 290.00, 'كروس خفيفة بجيوب متعددة للاستخدام اليومي.', 'p8.png'),
(9, 'شنطة صدر رياضية', 'chest', 210.00, 'شنطة صدر صغيرة بسوستة مخفية للموبايل والمحفظة.', 'p9.png'),
(10, 'شنطة صدر مقاومة للماء', 'chest', 260.00, 'مناسبة للمشي والدراجات، بحزام مريح.', 'p10.png'),
(11, 'شنطة بطن للسفر', 'waist', 180.00, 'شنطة وسط بجيب سري لحفظ المقتنيات.', 'p11.png'),
(12, 'شنطة بطن جلد', 'waist', 230.00, 'تصميم كلاسيك بحزام قابل للتعديل وسوستين.', 'p12.png')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    category = VALUES(category),
    price = VALUES(price),
    description = VALUES(description),
    image = VALUES(image);

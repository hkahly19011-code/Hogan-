-- استوردوه من phpMyAdmin بعد ما تنشئوا القاعدة من لوحة الاستضافة
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(20) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description TEXT,
  image VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
CREATE TABLE IF NOT EXISTS inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
INSERT INTO products (name,category,price,description,image) VALUES
('شنطة سفر كبيرة 60 لتر','travel',950,'شنطة سفر قماش مقاوم للماء، بعجل وسوستة مزدوجة وجيوب جانبية.','p1.png'),
('شنطة سفر دافل رياضية','travel',620,'خفيفة وواسعة، مناسبة للرحلات القصيرة والجيم.','p2.png'),
('ترولي كابين 20 بوصة','trolley',1450,'ترولي بلاستيك صلب بقفل أمان وعجل 360 درجة، مقاس مسموح في الطائرة.','p3.png'),
('ترولي كبير 28 بوصة','trolley',2200,'ترولي واسع للسفر الطويل بقفل TSA ومقبض قابل للتعديل.','p4.png'),
('شنطة ظهر مدرسية','backpack',480,'بطانة مبطنة للظهر وجيب للّاب توب وجيوب جانبية للزجاجة.','p5.png'),
('شنطة ظهر لاب توب 15.6','backpack',760,'مقاومة للماء بمنفذ USB خارجي لشحن الموبايل.','p6.png'),
('شنطة كروس جلد','crossbody',390,'كروس أنيقة بجلد صناعي وحزام قابل للضبط.','p7.png'),
('شنطة كروس عملية','crossbody',290,'كروس خفيفة بجيوب متعددة للاستخدام اليومي.','p8.png'),
('شنطة صدر رياضية','chest',210,'شنطة صدر صغيرة بسوستة مخفية للموبايل والمحفظة.','p9.png'),
('شنطة صدر مقاومة للماء','chest',260,'مناسبة للمشي والدراجات، بحزام مريح.','p10.png'),
('شنطة بطن للسفر','waist',180,'شنطة وسط بجيب سري لحفظ الفلوس والباسبور.','p11.png'),
('شنطة بطن جلد','waist',230,'تصميم كلاسيك بحزام قابل للتعديل وسوستين.','p12.png');

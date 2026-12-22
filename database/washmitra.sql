-- WashMitra database. Import in phpMyAdmin (or: mysql -u root < washmitra.sql)
CREATE DATABASE IF NOT EXISTS washmitra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE washmitra;
SET NAMES utf8mb4;

CREATE TABLE settings (k VARCHAR(60) PRIMARY KEY, v TEXT NOT NULL);
CREATE TABLE services (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(60) UNIQUE NOT NULL, name VARCHAR(100) NOT NULL,
  icon VARCHAR(40) NOT NULL DEFAULT 'bi-stars', description TEXT, sort_order INT DEFAULT 0, active TINYINT(1) DEFAULT 1);
CREATE TABLE options (id INT AUTO_INCREMENT PRIMARY KEY, service_id INT NOT NULL, slug VARCHAR(80) UNIQUE NOT NULL,
  label VARCHAR(120) NOT NULL, price DECIMAL(10,2) NOT NULL, unit ENUM('kg','item','set','panel') NOT NULL DEFAULT 'item',
  starting_at TINYINT(1) DEFAULT 0, sort_order INT DEFAULT 0, active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE);
CREATE TABLE pincodes (pin CHAR(6) PRIMARY KEY, area VARCHAR(255) NOT NULL, fee DECIMAL(10,2) NOT NULL DEFAULT 0);
CREATE TABLE coupons (code VARCHAR(20) PRIMARY KEY, type ENUM('percent','flat') NOT NULL, value DECIMAL(10,2) NOT NULL,
  max_discount DECIMAL(10,2) NULL, active TINYINT(1) DEFAULT 1);
CREATE TABLE policies (slug VARCHAR(60) PRIMARY KEY, title VARCHAR(120) NOT NULL, body TEXT NOT NULL, sort_order INT DEFAULT 0);
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, ref VARCHAR(30) UNIQUE NOT NULL, name VARCHAR(80) NOT NULL,
  mobile CHAR(10) NOT NULL, address VARCHAR(300) NOT NULL, area VARCHAR(80) NOT NULL, pin CHAR(6) NOT NULL,
  pickup_date DATE NOT NULL, time_slot VARCHAR(80) NOT NULL, delivery VARCHAR(160) NOT NULL, notes VARCHAR(400) DEFAULT '',
  coupon VARCHAR(20) DEFAULT NULL, subtotal DECIMAL(10,2), min_adj DECIMAL(10,2), discount DECIMAL(10,2), fee DECIMAL(10,2),
  total DECIMAL(10,2), status ENUM('new','confirmed','picked_up','processing','ready','delivered','cancelled') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(status), INDEX(created_at));
CREATE TABLE order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, label VARCHAR(120) NOT NULL,
  unit VARCHAR(10) NOT NULL, qty DECIMAL(8,2) NOT NULL, price DECIMAL(10,2) NOT NULL, line_total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE);
CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(40) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL);

INSERT INTO settings (k,v) VALUES
('brandName','WashMitra Laundry & Dry Care'),
('tagline','Laundry Day, Made Easy.'),
('referencePrefix','WM'),
('whatsappNumber','919810893219'),
('contactNumber','+91 9810893219'),
('email',''),
('shopAddress','Bhajanpura near sandhya public school Delhi-110094'),
('serviceAreaName','Bhajanpura Delhi-110094'),
('defaultDeliveryFee','30'),
('minimumOrder','199'),
('bookingWindowDays','30'),
('minLeadHours','2'),
('showSamplePriceNotice','1'),
('openingHours','[{"days":"Monday - Saturday","hours":"9:00 AM - 8:00 PM"},{"days":"Sunday","hours":"10:00 AM - 2:00 PM"}]'),
('social','{"instagram":"","facebook":"","googleBusiness":""}'),
('timeSlots','[{"id":"morning","label":"Morning (9 AM - 12 PM)","startHour":9},{"id":"afternoon","label":"Afternoon (12 PM - 4 PM)","startHour":12},{"id":"evening","label":"Evening (4 PM - 8 PM)","startHour":16}]'),
('deliveryOptions','[{"id":"same","label":"Deliver to my pickup address","needsNote":false},{"id":"different","label":"Deliver to a different address (write it in Special instructions)","needsNote":true}]');

INSERT INTO services (slug,name,icon,description,sort_order) VALUES
('wash-fold','Wash & Fold','bi-basket2','Everyday clothes washed, dried and neatly folded. Priced by weight.',1),
('wash-iron','Wash & Iron','bi-droplet-half','Washed, dried and pressed so clothes are ready to wear. Priced by weight.',2),
('steam-iron','Steam Ironing','bi-cloud-haze2','Crisp steam pressing for clothes you have already washed. Priced per item.',3),
('dry-clean','Dry Cleaning','bi-stars','Careful cleaning for delicate and formal wear. Choose the garment type.',4),
('blanket','Blanket Cleaning','bi-moon-stars','Deep cleaning for blankets and quilts. Final price depends on size and fabric.',5),
('curtain','Curtain Cleaning','bi-window','Curtains cleaned and returned neatly. Final price depends on size and fabric.',6),
('bedsheet','Bedsheet Cleaning','bi-grid-3x3-gap','Bedsheets and covers washed fresh. Final price depends on size and fabric.',7);

INSERT INTO options (service_id,slug,label,price,unit,starting_at,sort_order) VALUES
((SELECT id FROM services WHERE slug='wash-fold'),'wash-fold','Wash & Fold',99,'kg',0,1),
((SELECT id FROM services WHERE slug='wash-iron'),'wash-iron','Wash & Iron',129,'kg',0,1),
((SELECT id FROM services WHERE slug='steam-iron'),'steam-iron','Steam Ironing',15,'item',0,1),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-shirt','Shirt - Dry Cleaning',100,'item',0,1),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-trouser','Trouser - Dry Cleaning',150,'item',0,2),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-suit','3-Piece Suit - Dry Cleaning',450,'set',0,3),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-2-piece-suit','2-Piece Suit - Dry Cleaning',350,'set',0,4),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-blazer','Blazer - Dry Cleaning',180,'item',0,5),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-saree','Saree - Dry Cleaning',250,'item',0,6),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-silk-saree','Silk Saree - Dry Cleaning',350,'item',0,7),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-lehenga','Lehenga - Dry Cleaning',600,'item',0,8),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-sherwani','Sherwani - Dry Cleaning',500,'item',0,9),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-sweater','Sweater - Dry Cleaning',150,'item',0,10),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-jacket','Jacket - Dry Cleaning',250,'item',0,11),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-party-wear-dress','Party Wear Dress - Dry Cleaning',300,'item',0,12),
((SELECT id FROM services WHERE slug='dry-clean'),'dry-woollen-coat','Woollen Coat - Dry Cleaning',350,'item',0,13),
((SELECT id FROM services WHERE slug='blanket'),'blanket','Blanket Cleaning',199,'item',1,1),
((SELECT id FROM services WHERE slug='curtain'),'curtain','Curtain Cleaning',99,'panel',1,1),
((SELECT id FROM services WHERE slug='bedsheet'),'bedsheet','Bedsheet Cleaning',99,'item',1,1);

INSERT INTO pincodes (pin,area,fee) VALUES
('110053','Maujpur, Seelampur, Brahampuri, Jagjit Nagar, Jafrabad, New Usmanpur, Garhi Mandu',50),
('110090','Badarpur Khadar, Shriram Colony, Shaheed Bhagat Singh Colony',50),
('110093','Nand Nagri, Harsh Vihar, Sunder Nagari, Mandoli, Saboli, Loni Road Housing Complex',50),
('110094','Bhajanpura, Khajoori Khas, Karawal Nagar, Sonia Vihar, Sabhapur, Gokalpuri, Dayalpur, Johripur',0);

INSERT INTO policies (slug,title,body,sort_order) VALUES
('garment-handling','Garment handling','We check garments for care labels and visible damage when we receive them.

We follow the care label where one is present. Garments without a label are cleaned using our best judgement.

Please remove valuables and loose items from pockets before pickup.',1),
('stain-treatment','Stain-treatment limitations','We will try to treat stains, but we cannot promise that every stain, mark or discolouration will come out.

Old, set-in or unknown stains, and some fabrics and dyes, may not respond to treatment.',2),
('cancellation','Cancellation policy','You can cancel or reschedule a pickup by messaging us on WhatsApp before the pickup is made.',3),
('delivery-delays','Delivery delays','Delivery times are confirmed by the business when it accepts your order request. They may change because of weather, traffic, festivals or heavy workload.

We will let you know on WhatsApp if there is a delay.',4),
('lost-damaged','Lost or damaged garments','Please report any issue within 24 hours of delivery by WhatsApp, with photos. We will review each case and discuss a fair solution.',5),
('refund','Refund policy','If we cannot deliver a service you paid for, we will refund that amount. Refunds for quality complaints are decided after we inspect the garment.',6),
('privacy','Privacy policy','When you review your order, the details you enter (name, mobile number, address, pickup details and services) are saved in our order database so we can handle your pickup and delivery.

We also prepare a WhatsApp message with the same details that you choose to send. We use your details only to handle your order and do not sell them.

We do not collect card or payment details on this website.',7),
('terms','Terms of service','Prices shown are estimates. Final prices are confirmed by the business after pickup, weighing or inspection.

An order is accepted only when the business confirms it on WhatsApp. Opening WhatsApp does not mean your order has been received.',8);


-- Default admin: username admin / password admin123  (CHANGE IT after first login: Admin > Settings)
INSERT INTO admins (username,password_hash) VALUES ('admin','$2b$10$MNpXkx236Zw.4nqW9FlAWuPSIQ4CrgeFmRL79Kx1VxpbPf8/6zy3G');

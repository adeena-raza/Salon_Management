-- ============================================================
-- Elegance Salon Management System
-- Database: management
-- Import this file into phpMyAdmin to set up the database.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `management`;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('admin','receptionist','stylist','client') NOT NULL DEFAULT 'receptionist',
  `phone`      VARCHAR(20) DEFAULT NULL,
  `status`     ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: staff
-- ============================================================
CREATE TABLE `staff` (
  `id`              INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`         INT DEFAULT NULL,
  `name`            VARCHAR(100) NOT NULL,
  `email`           VARCHAR(150) DEFAULT NULL,
  `phone`           VARCHAR(20) DEFAULT NULL,
  `role`            VARCHAR(50) DEFAULT 'Stylist',
  `specialization`  VARCHAR(100) DEFAULT NULL,
  `commission_rate` DECIMAL(5,2) DEFAULT 10.00,
  `hire_date`       DATE DEFAULT NULL,
  `status`          ENUM('Active','Inactive') DEFAULT 'Active',
  `bio`             TEXT DEFAULT NULL,
  `image`           VARCHAR(255) DEFAULT NULL,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: clients
-- ============================================================
CREATE TABLE `clients` (
  `id`                   INT AUTO_INCREMENT PRIMARY KEY,
  `name`                 VARCHAR(100) NOT NULL,
  `email`                VARCHAR(150) DEFAULT NULL,
  `phone`                VARCHAR(20) DEFAULT NULL,
  `address`              TEXT DEFAULT NULL,
  `date_of_birth`        DATE DEFAULT NULL,
  `preferred_stylist_id` INT DEFAULT NULL,
  `preferred_service_id` INT DEFAULT NULL,
  `notes`                TEXT DEFAULT NULL,
  `created_at`           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`preferred_stylist_id`) REFERENCES `staff`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: services
-- ============================================================
CREATE TABLE `services` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(100) NOT NULL,
  `category`    VARCHAR(50) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `duration`    INT DEFAULT 60 COMMENT 'Duration in minutes',
  `price`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status`      ENUM('Active','Inactive') DEFAULT 'Active',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: staff_services
-- ============================================================
CREATE TABLE `staff_services` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `staff_id`   INT NOT NULL,
  `service_id` INT NOT NULL,
  UNIQUE KEY `unique_staff_service` (`staff_id`, `service_id`),
  FOREIGN KEY (`staff_id`)   REFERENCES `staff`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: appointments
-- ============================================================
CREATE TABLE `appointments` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `client_id`        INT NOT NULL,
  `service_id`       INT NOT NULL,
  `staff_id`         INT NOT NULL,
  `appointment_date` DATE NOT NULL,
  `start_time`       TIME NOT NULL,
  `end_time`         TIME DEFAULT NULL,
  `status`           ENUM('pending','confirmed','completed','cancelled','rescheduled') DEFAULT 'pending',
  `notes`            TEXT DEFAULT NULL,
  `created_at`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`client_id`)  REFERENCES `clients`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`staff_id`)   REFERENCES `staff`(`id`)    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: staff_shifts
-- ============================================================
CREATE TABLE `staff_shifts` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `staff_id`   INT NOT NULL,
  `shift_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time`   TIME NOT NULL,
  `status`     ENUM('Scheduled','Completed','Cancelled') DEFAULT 'Scheduled',
  FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: staff_tasks
-- ============================================================
CREATE TABLE `staff_tasks` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `staff_id`    INT NOT NULL,
  `title`       VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `task_date`   DATE DEFAULT NULL,
  `status`      ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
  `priority`    ENUM('Low','Normal','High') DEFAULT 'Normal',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: suppliers
-- ============================================================
CREATE TABLE `suppliers` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `company`    VARCHAR(150) DEFAULT NULL,
  `email`      VARCHAR(150) DEFAULT NULL,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `address`    TEXT DEFAULT NULL,
  `status`     ENUM('Active','Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: inventory
-- ============================================================
CREATE TABLE `inventory` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_id`   INT DEFAULT NULL,
  `product_name`  VARCHAR(150) NOT NULL,
  `category`      VARCHAR(80) DEFAULT NULL,
  `quantity`      INT NOT NULL DEFAULT 0,
  `unit`          VARCHAR(30) DEFAULT 'Piece',
  `cost_price`    DECIMAL(10,2) DEFAULT 0.00,
  `reorder_level` INT DEFAULT 5,
  `status`        ENUM('In Stock','Low Stock','Out of Stock') DEFAULT 'In Stock',
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: purchase_orders
-- ============================================================
CREATE TABLE `purchase_orders` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_id`   INT DEFAULT NULL,
  `order_date`    DATE NOT NULL,
  `expected_date` DATE DEFAULT NULL,
  `status`        ENUM('Pending','Ordered','Received','Cancelled') DEFAULT 'Pending',
  `total_amount`  DECIMAL(10,2) DEFAULT 0.00,
  `notes`         TEXT DEFAULT NULL,
  FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: purchase_order_items
-- ============================================================
CREATE TABLE `purchase_order_items` (
  `id`                INT AUTO_INCREMENT PRIMARY KEY,
  `purchase_order_id` INT NOT NULL,
  `inventory_id`      INT DEFAULT NULL,
  `quantity`          INT DEFAULT 1,
  `unit_cost`         DECIMAL(10,2) DEFAULT 0.00,
  `total`             DECIMAL(10,2) DEFAULT 0.00,
  FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`inventory_id`)      REFERENCES `inventory`(`id`)       ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: invoices
-- ============================================================
CREATE TABLE `invoices` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `client_id`      INT DEFAULT NULL,
  `appointment_id` INT DEFAULT NULL,
  `invoice_number` VARCHAR(30) NOT NULL UNIQUE,
  `invoice_date`   DATE NOT NULL,
  `subtotal`       DECIMAL(10,2) DEFAULT 0.00,
  `discount`       DECIMAL(10,2) DEFAULT 0.00,
  `tax`            DECIMAL(10,2) DEFAULT 0.00,
  `total`          DECIMAL(10,2) DEFAULT 0.00,
  `status`         ENUM('Paid','Pending','Partial') DEFAULT 'Pending',
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`client_id`)      REFERENCES `clients`(`id`)      ON DELETE SET NULL,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: invoice_items
-- ============================================================
CREATE TABLE `invoice_items` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_id`  INT NOT NULL,
  `service_id`  INT DEFAULT NULL,
  `description` VARCHAR(200) NOT NULL,
  `quantity`    INT DEFAULT 1,
  `price`       DECIMAL(10,2) DEFAULT 0.00,
  `total`       DECIMAL(10,2) DEFAULT 0.00,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: payments
-- ============================================================
CREATE TABLE `payments` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `client_id`      INT DEFAULT NULL,
  `appointment_id` INT DEFAULT NULL,
  `invoice_id`     INT DEFAULT NULL,
  `amount`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('Cash','Card','Bank Transfer','Online') DEFAULT 'Cash',
  `payment_date`   DATE NOT NULL,
  `status`         ENUM('Paid','Pending','Partial','Refunded') DEFAULT 'Pending',
  `reference`      VARCHAR(100) DEFAULT NULL,
  `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`client_id`)      REFERENCES `clients`(`id`)      ON DELETE SET NULL,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`invoice_id`)     REFERENCES `invoices`(`id`)     ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: notifications
-- ============================================================
CREATE TABLE `notifications` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT DEFAULT NULL,
  `title`      VARCHAR(200) NOT NULL,
  `message`    TEXT DEFAULT NULL,
  `type`       ENUM('Appointment','Payment','Inventory','Staff','Feedback','General') DEFAULT 'General',
  `is_read`    TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: feedback
-- ============================================================
CREATE TABLE `feedback` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `client_name` VARCHAR(100) NOT NULL,
  `email`       VARCHAR(150) DEFAULT NULL,
  `rating`      TINYINT DEFAULT 5,
  `subject`     VARCHAR(200) DEFAULT NULL,
  `message`     TEXT DEFAULT NULL,
  `status`      ENUM('New','Reviewed','Hidden') DEFAULT 'New',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: contact_messages
-- ============================================================
CREATE TABLE `contact_messages` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) DEFAULT NULL,
  `phone`      VARCHAR(20) DEFAULT NULL,
  `subject`    VARCHAR(200) DEFAULT NULL,
  `message`    TEXT NOT NULL,
  `status`     ENUM('New','Read','Replied') DEFAULT 'New',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- DEMO DATA — Users (passwords hashed: password123)
-- ============================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `phone`, `status`) VALUES
('Nadia Khan',    'admin@elegance.com',         '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'admin',        '+92 300 9876543', 'Active'),
('Mariam Saeed',  'receptionist@elegance.com',  '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'receptionist', '+92 321 5554433', 'Active'),
('Ayesha Khan',   'stylist@elegance.com',       '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'stylist',      '+92 333 1122334', 'Active'),
('Zara Ahmed',    'zara@elegance.com',           '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'stylist',      '+92 345 6677889', 'Active'),
('Sana Malik',    'sana@elegance.com',           '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'stylist',      '+92 311 9988776', 'Active'),
('Mehak Ali',     'mehak@elegance.com',          '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'stylist',      '+92 302 3344556', 'Active');
-- Client portal demo account (same password used by the included demo staff accounts).
INSERT INTO `users` (`name`, `email`, `password`, `role`, `phone`, `status`) VALUES
('Sara Ahmed', 'sara.ahmed@gmail.com', '$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe', 'client', '0345-1234567', 'Active');

-- ============================================================
-- DEMO DATA — Staff
-- ============================================================
INSERT INTO `staff` (`user_id`, `name`, `email`, `phone`, `role`, `specialization`, `commission_rate`, `hire_date`, `status`, `bio`) VALUES
(3, 'Ayesha Khan',  'ayesha@elegance.com', '+92 333 1122334', 'Stylist',      'Hair Styling & Treatments',  10.00, '2020-03-15', 'Active', 'Expert hair stylist with 8 years experience.'),
(4, 'Zara Ahmed',   'zara@elegance.com',   '+92 345 6677889', 'Stylist',      'Facial & Skin Treatments',   10.00, '2021-06-01', 'Active', 'Certified esthetician specializing in facials.'),
(5, 'Sana Malik',   'sana@elegance.com',   '+92 311 9988776', 'Stylist',      'Nails & Manicure/Pedicure',   8.00, '2022-01-10', 'Active', 'Nail art specialist with creative flair.'),
(6, 'Mehak Ali',    'mehak@elegance.com',  '+92 302 3344556', 'Stylist',      'Bridal Makeup & Hair',       12.00, '2019-09-20', 'Active', 'Bridal specialist, featured in Diva magazine.'),
(NULL, 'Hina Raza',  'hina@elegance.com',  '+92 300 2233445', 'Stylist',      'Hair Coloring',               8.00, '2023-03-01', 'Active', 'Hair color expert with vivid coloring skills.'),
(NULL, 'Sara Baig',  'sara.b@elegance.com','+92 321 7766554', 'Receptionist', 'Front Desk',                  0.00, '2022-07-15', 'Active', 'Experienced front desk manager.'),
(NULL, 'Farah Naz',  'farah@elegance.com', '+92 333 8899001', 'Stylist',      'Waxing & Threading',          7.00, '2023-06-01', 'Active', 'Threading and waxing specialist.'),
(NULL, 'Amna Shah',  'amna@elegance.com',  '+92 345 1122998', 'Stylist',      'Skincare',                    9.00, '2021-11-01', 'Active', 'Skincare specialist with diploma in cosmetology.');

-- ============================================================
-- DEMO DATA — Services
-- ============================================================
INSERT INTO `services` (`name`, `category`, `description`, `duration`, `price`, `status`) VALUES
('Hair Styling',       'Hair',        'Professional blow-dry and styling for any occasion.',                  60,  2500.00, 'Active'),
('Hair Cutting',       'Hair',        'Expert cut and trim customized to your face shape.',                   45,  1500.00, 'Active'),
('Hair Coloring',      'Hair',        'Full colour, highlights or balayage by certified stylists.',          120,  5000.00, 'Active'),
('Hair Treatment',     'Hair',        'Deep conditioning and keratin treatments for healthy hair.',            90,  3500.00, 'Active'),
('Bridal Hair',        'Hair',        'Complete bridal hair styling with accessories.',                      150,  8000.00, 'Active'),
('Classic Facial',     'Facial/Skin', 'Deep cleansing facial for glowing, refreshed skin.',                   60,  2800.00, 'Active'),
('Deluxe Facial',      'Facial/Skin', 'Advanced multi-step facial with premium products.',                    90,  4500.00, 'Active'),
('Anti-Aging Facial',  'Facial/Skin', 'Firming and lifting facial treatment.',                                75,  5500.00, 'Active'),
('Manicure',           'Nails',       'Classic manicure with nail shaping, cuticle care, and polish.',        45,  1200.00, 'Active'),
('Pedicure',           'Nails',       'Relaxing pedicure with scrub, massage, and polish.',                   60,  1500.00, 'Active'),
('Gel Manicure',       'Nails',       'Long-lasting gel polish manicure.',                                    60,  1800.00, 'Active'),
('Nail Art',           'Nails',       'Custom nail art designs.',                                             45,  2000.00, 'Active'),
('Bridal Makeup',      'Makeup',      'Full bridal makeup with airbrush finish.',                            120,  9000.00, 'Active'),
('Party Makeup',       'Makeup',      'Glamorous evening makeup for parties and events.',                     60,  4000.00, 'Active'),
('Eyebrow Shaping',    'Facial/Skin', 'Precision threading and shaping of eyebrows.',                        20,   500.00, 'Active'),
('Waxing - Full Arms', 'Facial/Skin', 'Smooth, long-lasting hair removal for arms.',                         30,  1000.00, 'Active'),
('Waxing - Full Legs', 'Facial/Skin', 'Full leg waxing for silky smooth skin.',                               45,  1500.00, 'Active'),
('Head Massage',       'Hair',        'Relaxing scalp and head massage.',                                     30,   800.00, 'Active'),
('Scalp Treatment',    'Hair',        'Specialized treatment for dandruff and scalp health.',                  60,  2000.00, 'Active'),
('Straightening',      'Hair',        'Permanent straightening treatment.',                                  180,  8000.00, 'Active');

-- ============================================================
-- DEMO DATA — Staff Services (assignment)
-- ============================================================
INSERT INTO `staff_services` (`staff_id`, `service_id`) VALUES
(1,1),(1,2),(1,4),(1,18),(1,19),(1,20),
(2,6),(2,7),(2,8),(2,15),(2,16),(2,17),
(3,9),(3,10),(3,11),(3,12),
(4,13),(4,14),(4,5),
(5,3),(5,20),(5,1),
(7,15),(7,16),(7,17),
(8,6),(8,7),(8,8);

-- ============================================================
-- DEMO DATA — Clients
-- ============================================================
INSERT INTO `clients` (`name`, `email`, `phone`, `address`, `preferred_stylist_id`, `notes`) VALUES
('Sara Ahmed',    'sara.ahmed@gmail.com',    '0345-1234567', 'Defence, Karachi',      1, 'Prefers morning appointments.'),
('Hira Khan',     'hira.khan@gmail.com',     '0312-9876543', 'Gulshan, Karachi',      3, 'Allergic to certain nail polishes.'),
('Areeba Ali',    'areeba.ali@gmail.com',    '0321-5554433', 'Clifton, Karachi',      2, 'Regular monthly facial.'),
('Fatima Hassan', 'fatima.h@gmail.com',      '0333-7788990', 'PECHS, Karachi',        1, 'Prefers weekend slots.'),
('Minal Tariq',   'minal.tariq@gmail.com',   '0302-1122334', 'North Nazimabad, Khi', 4, 'Bridal client - Oct wedding.'),
('Alishba Raza',  'alishba.raza@gmail.com',  '0311-4455667', 'DHA, Karachi',         1, 'Hair treatment every 3 months.'),
('Mahnoor Shah',  'mahnoor.s@gmail.com',     '0345-9900112', 'Gulshan, Karachi',     3, 'Prefer Sana for nails.'),
('Zainab Mir',    'zainab.mir@gmail.com',    '0321-3344556', 'Defence, Karachi',      2, 'Sensitive skin.'),
('Noor Fatima',   'noor.f@gmail.com',        '0300-5566778', 'Clifton, Karachi',     NULL, NULL),
('Eman Yousaf',   'eman.y@gmail.com',        '0333-8899001', 'Tariq Road, Karachi',  NULL, NULL),
('Sabiha Awan',   'sabiha.a@gmail.com',      '0302-2233445', 'Saddar, Karachi',       1, 'Hair styling on weekends.'),
('Rida Farooq',   'rida.f@gmail.com',        '0311-6677889', 'Korangi, Karachi',      3, NULL),
('Laiba Qureshi', 'laiba.q@gmail.com',       '0345-3344556', 'FB Area, Karachi',     NULL, NULL),
('Amna Siddiqui', 'amna.s@gmail.com',        '0321-9988776', 'Nazimabad, Karachi',   NULL, NULL),
('Kiran Butt',    'kiran.b@gmail.com',       '0333-5566334', 'Gulberg, Karachi',      4, 'Bridal makeup for November.');

-- ============================================================
-- DEMO DATA — Appointments
-- ============================================================
INSERT INTO `appointments` (`client_id`, `service_id`, `staff_id`, `appointment_date`, `start_time`, `end_time`, `status`, `notes`) VALUES
(1,  1, 1, CURDATE(), '09:00:00', '10:00:00', 'confirmed',  'Regular client - morning slot'),
(2,  9, 3, CURDATE(), '10:00:00', '10:45:00', 'pending',    NULL),
(3,  6, 2, CURDATE(), '11:30:00', '12:30:00', 'confirmed',  'Monthly facial'),
(4,  1, 1, CURDATE(), '13:00:00', '14:00:00', 'pending',    NULL),
(5, 13, 4, CURDATE(), '15:30:00', '17:30:00', 'confirmed',  'Bridal trial'),
(6,  4, 1, DATE_SUB(CURDATE(),INTERVAL 2 DAY), '09:00:00', '10:30:00', 'completed', 'Regular treatment'),
(7, 10, 3, DATE_SUB(CURDATE(),INTERVAL 2 DAY), '11:00:00', '12:00:00', 'completed', NULL),
(8,  7, 2, DATE_SUB(CURDATE(),INTERVAL 3 DAY), '14:00:00', '15:30:00', 'completed', NULL),
(9,  2, 1, DATE_SUB(CURDATE(),INTERVAL 4 DAY), '09:00:00', '09:45:00', 'completed', NULL),
(10, 6, 2, DATE_SUB(CURDATE(),INTERVAL 5 DAY), '10:00:00', '11:00:00', 'completed', NULL),
(11, 1, 1, DATE_ADD(CURDATE(),INTERVAL 1 DAY), '09:00:00', '10:00:00', 'confirmed',  NULL),
(12, 9, 3, DATE_ADD(CURDATE(),INTERVAL 1 DAY), '11:00:00', '11:45:00', 'pending',    NULL),
(13, 7, 2, DATE_ADD(CURDATE(),INTERVAL 2 DAY), '14:00:00', '15:30:00', 'pending',    NULL),
(14,14, 4, DATE_ADD(CURDATE(),INTERVAL 3 DAY), '16:00:00', '17:00:00', 'pending',    NULL),
(15,13, 4, DATE_ADD(CURDATE(),INTERVAL 7 DAY), '10:00:00', '12:00:00', 'pending',    'Bridal prep - November wedding');

-- ============================================================
-- DEMO DATA — Suppliers
-- ============================================================
INSERT INTO `suppliers` (`name`, `company`, `email`, `phone`, `address`, `status`) VALUES
('Ahmed Cosmetics', 'Ahmed Cosmetics Pvt Ltd',  'sales@ahmedcosmetics.pk',  '021-35001234', 'Saddar, Karachi',       'Active'),
('Beauty World',    'Beauty World Distributors', 'info@beautyworld.pk',      '021-36662222', 'Jodia Bazaar, Karachi', 'Active'),
('Glow Supplies',   'Glow Supplies Co.',         'orders@glowsupplies.pk',   '021-32233445', 'North Karachi',         'Active'),
('Pro Beauty',      'Pro Beauty International',  'pk@probeauty.com',         '021-35559988', 'I.I. Chundrigar Rd',   'Active'),
('Hair Hub',        'Hair Hub Pakistan',          'contact@hairhub.pk',       '021-37770011', 'Gulshan, Karachi',     'Active'),
('Nail Studio Co.', 'Nail Studio Pakistan',       'sales@nailstudio.pk',      '021-34441122', 'Clifton, Karachi',     'Active'),
('Skin Science',    'Skin Science Ltd',           'info@skinsciencepk.com',   '021-38882233', 'Defence, Karachi',     'Active'),
('Luxe Beauty',     'Luxe Beauty Imports',        'luxebeauty@email.com',     '021-35554433', 'Tariq Road, Karachi',  'Active');

-- ============================================================
-- DEMO DATA — Inventory
-- ============================================================
INSERT INTO `inventory` (`supplier_id`, `product_name`, `category`, `quantity`, `unit`, `cost_price`, `reorder_level`, `status`) VALUES
(1, 'Professional Shampoo',      'Hair Care',  3,  'Bottle', 850.00,  5, 'Low Stock'),
(1, 'Hair Conditioner',          'Hair Care',  2,  'Bottle', 650.00,  5, 'Low Stock'),
(2, 'Hair Color - Black',        'Hair Color',18,  'Box',    450.00,  8, 'In Stock'),
(2, 'Hair Color - Brown',        'Hair Color',15,  'Box',    450.00,  8, 'In Stock'),
(5, 'Hair Serum',                'Hair Care', 12,  'Bottle', 1200.00, 5, 'In Stock'),
(5, 'Keratin Treatment',         'Hair Care',  7,  'Kit',    3500.00, 3, 'In Stock'),
(7, 'Facial Cream - Whitening',  'Skin Care',  4,  'Jar',    1500.00, 5, 'Low Stock'),
(7, 'Facial Cleanser',           'Skin Care', 14,  'Bottle',  750.00, 5, 'In Stock'),
(7, 'Toner',                     'Skin Care',  9,  'Bottle',  600.00, 5, 'In Stock'),
(6, 'Nail Polish - Red',         'Nails',      4,  'Piece',   350.00, 6, 'Low Stock'),
(6, 'Nail Polish - Pink',        'Nails',     22,  'Piece',   350.00, 6, 'In Stock'),
(6, 'Gel Polish Set',            'Nails',      8,  'Set',    1800.00, 4, 'In Stock'),
(3, 'Wax Strips',                'Waxing',    30,  'Packet',  250.00,10, 'In Stock'),
(3, 'Waxing Wax',                'Waxing',     0,  'Jar',     400.00, 5, 'Out of Stock'),
(8, 'Moisturizer SPF50',         'Skin Care',  6,  'Tube',   1100.00, 5, 'In Stock'),
(1, 'Hair Mask',                 'Hair Care', 11,  'Jar',     900.00, 5, 'In Stock'),
(4, 'Setting Spray',             'Makeup',     5,  'Bottle',  700.00, 4, 'In Stock'),
(4, 'Foundation Palette',        'Makeup',     3,  'Piece',  2500.00, 4, 'Low Stock'),
(2, 'Cotton Pads',               'Misc',      50,  'Pack',    150.00,15, 'In Stock'),
(2, 'Disposable Gloves',         'Misc',       1,  'Box',     250.00, 5, 'Low Stock');

-- ============================================================
-- DEMO DATA — Invoices
-- ============================================================
INSERT INTO `invoices` (`client_id`, `appointment_id`, `invoice_number`, `invoice_date`, `subtotal`, `discount`, `tax`, `total`, `status`) VALUES
(6, 6, 'INV-2026-001', DATE_SUB(CURDATE(),INTERVAL 2 DAY), 3500.00, 0.00, 0.00, 3500.00, 'Paid'),
(7, 7, 'INV-2026-002', DATE_SUB(CURDATE(),INTERVAL 2 DAY), 1500.00, 0.00, 0.00, 1500.00, 'Paid'),
(8, 8, 'INV-2026-003', DATE_SUB(CURDATE(),INTERVAL 3 DAY), 4500.00, 0.00, 0.00, 4500.00, 'Paid'),
(9, 9, 'INV-2026-004', DATE_SUB(CURDATE(),INTERVAL 4 DAY), 1500.00, 0.00, 0.00, 1500.00, 'Paid'),
(1, 1, 'INV-2026-005', CURDATE(),                           2500.00, 0.00, 0.00, 2500.00, 'Pending'),
(3, 3, 'INV-2026-006', CURDATE(),                           2800.00, 200.00, 0.00, 2600.00, 'Pending');

-- ============================================================
-- DEMO DATA — Invoice Items
-- ============================================================
INSERT INTO `invoice_items` (`invoice_id`, `service_id`, `description`, `quantity`, `price`, `total`) VALUES
(1, 4, 'Hair Treatment',  1, 3500.00, 3500.00),
(2,10, 'Pedicure',         1, 1500.00, 1500.00),
(3, 7, 'Deluxe Facial',   1, 4500.00, 4500.00),
(4, 2, 'Hair Cutting',    1, 1500.00, 1500.00),
(5, 1, 'Hair Styling',    1, 2500.00, 2500.00),
(6, 6, 'Classic Facial',  1, 2800.00, 2800.00);

-- ============================================================
-- DEMO DATA — Payments
-- ============================================================
INSERT INTO `payments` (`client_id`, `appointment_id`, `invoice_id`, `amount`, `payment_method`, `payment_date`, `status`, `reference`) VALUES
(6, 6, 1, 3500.00, 'Cash',   DATE_SUB(CURDATE(),INTERVAL 2 DAY), 'Paid',    'REC-001'),
(7, 7, 2, 1500.00, 'Card',   DATE_SUB(CURDATE(),INTERVAL 2 DAY), 'Paid',    'REC-002'),
(8, 8, 3, 4500.00, 'Cash',   DATE_SUB(CURDATE(),INTERVAL 3 DAY), 'Paid',    'REC-003'),
(9, 9, 4, 1500.00, 'Online', DATE_SUB(CURDATE(),INTERVAL 4 DAY), 'Paid',    'REC-004'),
(1, 1, 5, 2500.00, 'Cash',   CURDATE(),                           'Pending', NULL),
(3, 3, 6, 2600.00, 'Card',   CURDATE(),                           'Pending', NULL);

-- ============================================================
-- DEMO DATA — Staff Shifts
-- ============================================================
INSERT INTO `staff_shifts` (`staff_id`, `shift_date`, `start_time`, `end_time`, `status`) VALUES
(1, CURDATE(), '09:00:00', '17:00:00', 'Scheduled'),
(2, CURDATE(), '10:00:00', '18:00:00', 'Scheduled'),
(3, CURDATE(), '09:00:00', '17:00:00', 'Scheduled'),
(4, CURDATE(), '11:00:00', '19:00:00', 'Scheduled'),
(1, DATE_ADD(CURDATE(),INTERVAL 1 DAY), '09:00:00', '17:00:00', 'Scheduled'),
(2, DATE_ADD(CURDATE(),INTERVAL 1 DAY), '10:00:00', '18:00:00', 'Scheduled'),
(3, DATE_SUB(CURDATE(),INTERVAL 1 DAY), '09:00:00', '17:00:00', 'Completed'),
(4, DATE_SUB(CURDATE(),INTERVAL 1 DAY), '11:00:00', '19:00:00', 'Completed');

-- ============================================================
-- DEMO DATA — Staff Tasks
-- ============================================================
INSERT INTO `staff_tasks` (`staff_id`, `title`, `description`, `task_date`, `status`, `priority`) VALUES
(3, 'Restock nail polish shelf',    'Check and restock all nail polish colors.',  DATE_ADD(CURDATE(),INTERVAL 1 DAY), 'Pending',     'High'),
(1, 'Clean styling stations',       'Deep clean all styling stations after close.',CURDATE(),                          'In Progress', 'Normal'),
(3, 'Organize nail art supplies',   'Sort and organize nail art tools.',           DATE_ADD(CURDATE(),INTERVAL 2 DAY), 'Pending',     'Normal'),
(2, 'Update facial product stock',  'Count and update facial products in system.', CURDATE(),                          'Completed',   'Normal'),
(2, 'Deep clean facial room',       'Full sanitation of facial treatment room.',   DATE_ADD(CURDATE(),INTERVAL 3 DAY), 'Pending',     'High'),
(1, 'Inventory count - hair care',  'Count all hair care products.',               DATE_ADD(CURDATE(),INTERVAL 1 DAY), 'Pending',     'Normal');

-- ============================================================
-- DEMO DATA — Notifications
-- ============================================================
INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`, `is_read`) VALUES
(1, 'New Appointment Booked',        'Sara Ahmed booked Hair Styling for today at 09:00 AM.',           'Appointment', 0),
(1, 'Low Stock Alert',               'Professional Shampoo is running low (3 units remaining).',        'Inventory',   0),
(1, 'Payment Received',              'Payment of Rs. 3,500 received from Alishba Raza.',                'Payment',     0),
(1, 'New Feedback Submitted',        'Fatima Hassan submitted a 5-star review.',                        'Feedback',    1),
(1, 'Low Stock Alert',               'Waxing Wax is out of stock.',                                     'Inventory',   0),
(2, 'Appointment Confirmed',         'Areeba Ali appointment confirmed for today at 11:30 AM.',         'Appointment', 0),
(3, 'New Appointment Assigned',      'You have a new appointment: Minal Tariq - Bridal Makeup today.', 'Appointment', 0),
(1, 'Appointment Completed',         'Alishba Raza Hair Treatment marked as completed.',                'Appointment', 1),
(1, 'New Client Registered',         'Kiran Butt has been added as a new client.',                      'General',     1),
(1, 'Purchase Order Created',        'Purchase order created for Pro Beauty International.',            'General',     0);

-- ============================================================
-- DEMO DATA — Feedback
-- ============================================================
INSERT INTO `feedback` (`client_name`, `email`, `rating`, `subject`, `message`, `status`) VALUES
('Fatima Hassan',  'fatima.h@gmail.com',   5, 'Amazing hair styling!',   'Ayesha did an amazing job with my blow-dry. The salon is so clean and relaxing!', 'Reviewed'),
('Sara Ahmed',     'sara.ahmed@gmail.com', 5, 'Loved the facial',        'My skin feels amazing after the deluxe facial. Highly recommended!',              'Reviewed'),
('Hira Khan',      'hira.khan@gmail.com',  4, 'Great manicure',          'Very professional service, would love softer music in the salon.',                 'New'),
('Mahnoor Shah',   'mahnoor.s@gmail.com',  3, 'Wait time was long',      'Service was good but I waited 40 minutes past my appointment time.',              'New'),
('Areeba Ali',     'areeba.ali@gmail.com', 5, 'Bridal trial',            'My bridal makeup trial was perfect. Thank you Mehak!',                            'Reviewed'),
('Noor Fatima',    'noor.f@gmail.com',     4, 'Nice experience',         'Clean environment, friendly staff. Will visit again.',                             'New'),
('Zainab Mir',     'zainab.mir@gmail.com', 5, 'Excellent service',       'Best salon in Karachi! Zara is incredible at facials.',                           'Reviewed'),
('Eman Yousaf',    'eman.y@gmail.com',     4, 'Good overall',            'Good service. The nail art was really creative.',                                  'New'),
('Rida Farooq',    'rida.f@gmail.com',     5, 'Loved it!',               'My pedicure was so relaxing. Sana is very skilled.',                              'New'),
('Kiran Butt',     'kiran.b@gmail.com',    5, 'Bridal makeup artist',    'Mehak is amazing! My November booking is confirmed.',                             'New');

-- ============================================================
-- DONE. Import this file and run the project.
-- ============================================================


-- =============================================================
--  نظام إدارة تأجير السيارات - قاعدة البيانات
--  Car Rental Management System - Database Schema (MySQL / MariaDB)
-- =============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------- الإعدادات العامة (اسم الشركة، اللوغو، العملة...) ----------
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
    setting_key   VARCHAR(60) PRIMARY KEY,
    setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الفروع ----------
DROP TABLE IF EXISTS branches;
CREATE TABLE branches (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    phone   VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الأدوار والصلاحيات (قابلة للتوسعة بدون تعديل الكود) ----------
DROP TABLE IF EXISTS roles;
CREATE TABLE roles (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(50) NOT NULL UNIQUE,
    label VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS role_permissions;
CREATE TABLE role_permissions (
    role_id    INT NOT NULL,
    permission VARCHAR(60) NOT NULL,
    PRIMARY KEY (role_id, permission),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- المستخدمون (المدير والموظفون) ----------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id       INT NOT NULL,
    branch_id     INT NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id)   REFERENCES roles(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- السيارات ----------
DROP TABLE IF EXISTS cars;
CREATE TABLE cars (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    branch_id         INT NULL,
    brand             VARCHAR(50)  NOT NULL,
    model             VARCHAR(50)  NOT NULL,
    year              SMALLINT     NOT NULL,
    plate_number      VARCHAR(20)  NOT NULL UNIQUE,
    color             VARCHAR(30),
    seats             TINYINT      DEFAULT 5,
    fuel_type         VARCHAR(20)  DEFAULT 'بنزين',
    transmission      VARCHAR(20)  DEFAULT 'أوتوماتيك',
    daily_price       DECIMAL(12,2) NOT NULL,
    weekly_price      DECIMAL(12,2) NULL,
    monthly_price     DECIMAL(12,2) NULL,
    mileage           INT DEFAULT 0,
    status            VARCHAR(20) NOT NULL DEFAULT 'available', -- available | rented | maintenance | out_of_service
    image             VARCHAR(255),
    insurance_expiry  DATE NULL,
    license_expiry    DATE NULL,
    notes             TEXT,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الزبائن ----------
DROP TABLE IF EXISTS customers;
CREATE TABLE customers (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    full_name        VARCHAR(100) NOT NULL,
    phone            VARCHAR(30)  NOT NULL,
    national_id      VARCHAR(30)  NOT NULL UNIQUE,
    license_number   VARCHAR(30),
    license_image    VARCHAR(255),
    email            VARCHAR(100),
    address          VARCHAR(255),
    is_blacklisted   TINYINT(1) NOT NULL DEFAULT 0,
    blacklist_reason VARCHAR(255),
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الخدمات الإضافية (سائق، مقعد أطفال، GPS...) ----------
DROP TABLE IF EXISTS extras;
CREATE TABLE extras (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    price      DECIMAL(12,2) NOT NULL,
    price_type VARCHAR(10) NOT NULL DEFAULT 'per_day', -- per_day | fixed
    is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الحجوزات / عقود الإيجار ----------
DROP TABLE IF EXISTS rentals;
CREATE TABLE rentals (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    contract_no        VARCHAR(30) UNIQUE,
    customer_id        INT NOT NULL,
    car_id             INT NOT NULL,
    user_id            INT NULL,
    branch_id          INT NULL,
    start_date         DATE NOT NULL,
    end_date           DATE NOT NULL,
    actual_return_date DATE NULL,
    start_mileage      INT NULL,
    end_mileage        INT NULL,
    fuel_out           VARCHAR(20),
    fuel_in            VARCHAR(20),
    condition_out      TEXT,
    condition_in       TEXT,
    base_amount        DECIMAL(12,2) NOT NULL DEFAULT 0,
    extras_amount      DECIMAL(12,2) NOT NULL DEFAULT 0,
    late_fee           DECIMAL(12,2) NOT NULL DEFAULT 0,
    damage_fee         DECIMAL(12,2) NOT NULL DEFAULT 0,
    discount           DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_amount       DECIMAL(12,2) NOT NULL DEFAULT 0,
    deposit            DECIMAL(12,2) NOT NULL DEFAULT 0,
    deposit_status     VARCHAR(20) NOT NULL DEFAULT 'none', -- none | held | returned | deducted
    status             VARCHAR(20) NOT NULL DEFAULT 'reserved', -- pending | reserved | active | returned | cancelled
    source             VARCHAR(20) NOT NULL DEFAULT 'office',   -- office | online
    notes              TEXT,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (car_id)      REFERENCES cars(id),
    FOREIGN KEY (user_id)     REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (branch_id)   REFERENCES branches(id) ON DELETE SET NULL,
    INDEX idx_car_dates (car_id, start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS rental_extras;
CREATE TABLE rental_extras (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    rental_id INT NOT NULL,
    extra_id  INT NOT NULL,
    name      VARCHAR(100) NOT NULL,      -- نسخة من الاسم وقت الحجز
    price     DECIMAL(12,2) NOT NULL,     -- نسخة من السعر وقت الحجز
    total     DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE,
    FOREIGN KEY (extra_id)  REFERENCES extras(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الدفعات ----------
DROP TABLE IF EXISTS payments;
CREATE TABLE payments (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    rental_id INT NOT NULL,
    amount    DECIMAL(12,2) NOT NULL,
    method    VARCHAR(20) NOT NULL DEFAULT 'cash',    -- cash | transfer | card
    type      VARCHAR(20) NOT NULL DEFAULT 'payment', -- payment | deposit | refund
    user_id   INT NULL,
    notes     VARCHAR(255),
    paid_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- الصيانة ----------
DROP TABLE IF EXISTS maintenance;
CREATE TABLE maintenance (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    car_id           INT NOT NULL,
    type             VARCHAR(50) NOT NULL,
    description      TEXT,
    cost             DECIMAL(12,2) NOT NULL DEFAULT 0,
    maintenance_date DATE NOT NULL,
    mileage          INT NULL,
    next_due_date    DATE NULL,
    status           VARCHAR(20) NOT NULL DEFAULT 'scheduled', -- scheduled | in_progress | done
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
--  بيانات أولية
-- =============================================================
INSERT INTO settings (setting_key, setting_value) VALUES
('company_name',   'شركة الريان لتأجير السيارات'),
('company_phone',  '0999 000 000'),
('company_address','دمشق - سوريا'),
('logo',           ''),
('primary_color',  '#1e5aa8'),
('currency',       'ل.س'),
('late_fee_multiplier', '1.5'),
('default_deposit','500000'),
('alert_days',     '30'),
('contract_terms', 'يتعهد المستأجر بإعادة السيارة بنفس الحالة التي استلمها بها، ويتحمل كامل المسؤولية عن المخالفات المرورية والأضرار خلال فترة الإيجار.');

INSERT INTO branches (name, address, phone) VALUES
('المكتب الرئيسي', 'دمشق - المزة', '011 000 0001'),
('فرع حلب', 'حلب - الفرقان', '021 000 0002'),
('فرع حمص', 'حمص - الإنشاءات', '031 000 0003');

INSERT INTO roles (id, name, label) VALUES (1, 'admin', 'مدير'), (2, 'employee', 'موظف');

INSERT INTO role_permissions (role_id, permission) VALUES
(1,'cars.manage'),(1,'customers.manage'),(1,'rentals.manage'),(1,'payments.manage'),
(1,'maintenance.manage'),(1,'reports.view'),(1,'settings.manage'),(1,'users.manage'),
(2,'cars.manage'),(2,'customers.manage'),(2,'rentals.manage'),(2,'payments.manage'),(2,'maintenance.manage');

-- كلمة المرور لكلا الحسابين: 123456
INSERT INTO users (name, username, password_hash, role_id, branch_id) VALUES
('مدير النظام', 'admin',    '$2y$10$1SiV.2sIEQbwWHNZXNaT/uLUEPWL1yMaafqW5LLDEycXsRlxQBM/O', 1, 1),
('موظف الاستقبال', 'employee', '$2y$10$1SiV.2sIEQbwWHNZXNaT/uLUEPWL1yMaafqW5LLDEycXsRlxQBM/O', 2, 1);

INSERT INTO extras (name, price, price_type) VALUES
('سائق خاص', 150000, 'per_day'),
('مقعد أطفال', 20000, 'per_day'),
('جهاز GPS', 15000, 'per_day'),
('تأمين شامل', 50000, 'per_day'),
('توصيل السيارة للعنوان', 75000, 'fixed');

INSERT INTO cars (branch_id, brand, model, year, plate_number, color, seats, fuel_type, transmission, daily_price, weekly_price, monthly_price, mileage, status, insurance_expiry, license_expiry) VALUES
(1,'كيا','سيراتو',2022,'دمشق 512345','أبيض',5,'بنزين','أوتوماتيك',300000,1800000,6500000,42000,'available',  DATE_ADD(CURDATE(), INTERVAL 200 DAY), DATE_ADD(CURDATE(), INTERVAL 300 DAY)),
(1,'هيونداي','إلنترا',2021,'دمشق 498721','فضي',5,'بنزين','أوتوماتيك',280000,1700000,6000000,61000,'available', DATE_ADD(CURDATE(), INTERVAL 20 DAY),  DATE_ADD(CURDATE(), INTERVAL 150 DAY)),
(1,'تويوتا','لاندكروزر',2020,'دمشق 300112','أسود',7,'ديزل','أوتوماتيك',750000,4500000,16000000,88000,'available', DATE_ADD(CURDATE(), INTERVAL 120 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY)),
(2,'كيا','بيكانتو',2023,'حلب 120045','أحمر',4,'بنزين','عادي',180000,1100000,4000000,15000,'available',    DATE_ADD(CURDATE(), INTERVAL 250 DAY), DATE_ADD(CURDATE(), INTERVAL 350 DAY)),
(3,'هيونداي','توسان',2022,'حمص 778899','رمادي',5,'بنزين','أوتوماتيك',420000,2600000,9500000,35000,'maintenance', DATE_ADD(CURDATE(), INTERVAL 180 DAY), DATE_ADD(CURDATE(), INTERVAL 180 DAY));

INSERT INTO customers (full_name, phone, national_id, license_number, address) VALUES
('أحمد الخطيب', '0944 111 222', '01020304050', 'DL-55821', 'دمشق - كفرسوسة'),
('ريم العلي',   '0955 333 444', '02030405060', 'DL-77310', 'دمشق - المالكي');

INSERT INTO maintenance (car_id, type, description, cost, maintenance_date, mileage, next_due_date, status) VALUES
(5, 'تغيير زيت وفلاتر', 'صيانة دورية', 350000, CURDATE(), 35000, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'in_progress');

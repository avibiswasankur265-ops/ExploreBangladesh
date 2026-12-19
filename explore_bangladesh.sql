CREATE DATABASE IF NOT EXISTS explore_bangladesh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE explore_bangladesh;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(40) NOT NULL,
    status VARCHAR(15) NOT NULL DEFAULT 'Active',
    verified VARCHAR(15) NOT NULL DEFAULT 'Pending',
    phone VARCHAR(30) NOT NULL DEFAULT '',
    district VARCHAR(80) NOT NULL DEFAULT '',
    address TEXT,
    gender VARCHAR(15) DEFAULT '',
    birth_date DATE NULL,
    preferences TEXT,
    introduction TEXT,
    experience INT DEFAULT 0,
    languages VARCHAR(200) DEFAULT '',
    specialization VARCHAR(200) DEFAULT '',
    destinations TEXT,
    cost DECIMAL(12,2) DEFAULT 0,
    duration VARCHAR(100) DEFAULT '',
    tourists INT DEFAULT 1,
    image VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL DEFAULT '',
    district VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS businesses (
    room_types VARCHAR(255) DEFAULT '',
    night_price DECIMAL(12,2) DEFAULT 0,
    cuisine VARCHAR(255) DEFAULT '',
    food_cost DECIMAL(12,2) DEFAULT 0,
    additional_image VARCHAR(255) DEFAULT '',
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL DEFAULT '',
    category VARCHAR(255) NOT NULL DEFAULT '',
    district VARCHAR(255) NOT NULL DEFAULT '',
    address TEXT NOT NULL,
    contact_number VARCHAR(255) NOT NULL DEFAULT '',
    business_email VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    facilities VARCHAR(255) NOT NULL DEFAULT '',
    hours VARCHAR(255) NOT NULL DEFAULT '',
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS business_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    business_id INT NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    business_id INT NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    original_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    discount DECIMAL(12,2) NOT NULL DEFAULT 0,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status VARCHAR(255) NOT NULL DEFAULT '',
    discounted_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    UNIQUE (user_id,destination_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS visited_districts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    district VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE (user_id,district)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS travel_stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tour_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    destination VARCHAR(255) NOT NULL DEFAULT '',
    district VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    duration VARCHAR(255) NOT NULL DEFAULT '',
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    tourists INT NOT NULL,
    available_date DATE NOT NULL,
    availability VARCHAR(255) NOT NULL DEFAULT '',
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS guide_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_access_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    organization VARCHAR(150) NOT NULL,
    designation VARCHAR(150) NOT NULL,
    employee_id VARCHAR(100) NOT NULL,
    requested_role VARCHAR(100) NOT NULL,
    reason TEXT NOT NULL,
    specialization VARCHAR(200) DEFAULT '',
    introduction TEXT,
    status VARCHAR(15) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO users (id,full_name,email,password,role,status,verified,phone,district) VALUES (1,'Demo Traveler','traveler@example.com','$2y$12$3PnueFIOK7Cm1mkbXdCyr.hAcAX/p9zPXlAiFltYbKKXPXaIgqTKG','Traveler','Active','Approved','01712345678','Dhaka');
INSERT IGNORE INTO users (id,full_name,email,password,role,status,verified,phone,district) VALUES (2,'Demo Guide','guide@example.com','$2y$12$3PnueFIOK7Cm1mkbXdCyr.hAcAX/p9zPXlAiFltYbKKXPXaIgqTKG','Tour Guide','Active','Approved','01712345678','Dhaka');
INSERT IGNORE INTO users (id,full_name,email,password,role,status,verified,phone,district) VALUES (3,'Demo Owner','business@example.com','$2y$12$3PnueFIOK7Cm1mkbXdCyr.hAcAX/p9zPXlAiFltYbKKXPXaIgqTKG','Hotel & Restaurant Owner','Active','Approved','01712345678','Dhaka');
INSERT IGNORE INTO users (id,full_name,email,password,role,status,verified,phone,district) VALUES (4,'Demo Admin','admin@example.com','$2y$12$3PnueFIOK7Cm1mkbXdCyr.hAcAX/p9zPXlAiFltYbKKXPXaIgqTKG','Administrator','Active','Approved','01712345678','Dhaka');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (1,'Cox''s Bazar','Cox''s Bazar','Long sandy beaches and sea views.','images/cox.jpeg');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (2,'Sajek Valley','Rangamati','Green hills and cloud-covered viewpoints.','images/sajek.jpeg');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (3,'Sylhet','Sylhet','Tea gardens and rivers.','images/sylhet.jpeg');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (4,'Bandarban','Bandarban','Mountain landscapes.','images/bandarban.jpg');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (5,'Sundarbans','Khulna','Mangrove forest.','images/sundarbans.jpeg');
INSERT IGNORE INTO destinations (id,name,district,description,image) VALUES (6,'Saint Martin''s Island','Cox''s Bazar','Beautiful coastal views.','images/saint.jpeg');
INSERT IGNORE INTO businesses (id,user_id,name,category,district,address,contact_number,business_email,description,facilities,hours) VALUES (1,3,'Sea Breeze Demo Hotel','Hotel','Cox''s Bazar','Beach Road, demo location','01712345678','business@example.com','Fictional hotel for the project demo.','Wi-Fi, breakfast','24 hours'),(2,3,'Green Leaf Demo Restaurant','Restaurant','Dhaka','Demo Road, Dhaka','01712345678','business@example.com','Fictional restaurant for demonstration.','Family seating','9 AM – 10 PM');
INSERT IGNORE INTO offers (id,user_id,business_id,title,description,original_price,discount,start_date,end_date,status,discounted_price) VALUES (1,3,1,'Weekend stay','Demo discount',2500,20,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 365 DAY),'Active',2000);
INSERT IGNORE INTO tour_packages (id,user_id,title,destination,district,description,duration,price,tourists,available_date,availability) VALUES (1,2,'Tea garden walk','Sylhet','Sylhet','Fictional guided tour','1 day',1200,8,DATE_ADD(CURDATE(),INTERVAL 30 DAY),'Available');
INSERT IGNORE INTO business_posts (id,user_id,business_id,title,description) VALUES (1,3,1,'Welcome to Sea Breeze','New demo rooms available.');

UPDATE users SET address='Demo address, Sylhet', experience=3,languages='Bangla, English',specialization='Nature and wildlife tourism',destinations='Sylhet',cost=1200,duration='1 day',tourists=8,introduction='Fictional guide profile.' WHERE id=2 AND email='guide@example.com' AND address IS NULL;

-- Fill only empty classroom sample details.
UPDATE businesses SET room_types='Double room, family room',night_price=2500 WHERE id=1 AND user_id=3 AND name='Sea Breeze Demo Hotel' AND room_types='';
UPDATE businesses SET cuisine='Bangladeshi cuisine',food_cost=350 WHERE id=2 AND user_id=3 AND name='Green Leaf Demo Restaurant' AND cuisine='';

-- Update image paths from the previous folder structure.
UPDATE destinations SET image=REPLACE(image, 'Homepage/images/', 'images/') WHERE image LIKE 'Homepage/images/%';

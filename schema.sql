CREATE DATABASE IF NOT EXISTS sairan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sairan;
CREATE TABLE departments (
 id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(150) UNIQUE NOT NULL,
 fa VARCHAR(150) NOT NULL, active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;
INSERT INTO departments(name,fa) VALUES ('Human resources','منابع بشری'),('Services','خدمات'),('Facilities','تسهیلات'),('Sales','فروشات'),('Accounting','حسابداری'),('Support','پشتیبانی');
CREATE TABLE users (
 id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(60) UNIQUE NOT NULL,
 password_hash VARCHAR(255) NOT NULL, name VARCHAR(150) NOT NULL, phone VARCHAR(40) NOT NULL,
 role ENUM('admin','employee','customer','accountant') NOT NULL,
 dept INT, active BOOLEAN DEFAULT TRUE, version INT DEFAULT 1,
 FOREIGN KEY(dept) REFERENCES departments(id)
) ENGINE=InnoDB;
CREATE TABLE documents (
 owner_id INT PRIMARY KEY, mime VARCHAR(60) NOT NULL, contents MEDIUMBLOB NOT NULL,
 FOREIGN KEY(owner_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE contracts (
 id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(150) NOT NULL,
 kind ENUM('hotel','taxi','staff') NOT NULL, terms TEXT NOT NULL, expires DATE NOT NULL, active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;
CREATE TABLE services (
 id INT PRIMARY KEY AUTO_INCREMENT, dept INT NOT NULL, name VARCHAR(150) NOT NULL, fa VARCHAR(150) NOT NULL,
 kind ENUM('ticket','roundtrip','group','visa','car','cancellation') NOT NULL,
 price INT UNSIGNED NOT NULL, capacity INT UNSIGNED NOT NULL, active BOOLEAN DEFAULT TRUE,
 FOREIGN KEY(dept) REFERENCES departments(id)
) ENGINE=InnoDB;
INSERT INTO services(dept,name,fa,kind,price,capacity) VALUES
(4,'Kabul → Herat','کابل به هرات','ticket',5500,40),
(4,'Kabul ↔ Dubai','کابل به دوبی و برگشت','roundtrip',24000,25),
(2,'Bamyan group tour','سفر گروهی بامیان','group',3500,20),
(2,'Visa assistance','خدمات ویزا','visa',1500,100),
(3,'Airport transfer','تکسی میدان هوایی','car',600,50);
CREATE TABLE bookings (
 id INT PRIMARY KEY AUTO_INCREMENT, customer INT NOT NULL, service INT NOT NULL, assignee INT,
 travel DATE NOT NULL, details TEXT NOT NULL, amount INT UNSIGNED NOT NULL,
 status ENUM('new','pending','completed','cancelled') DEFAULT 'new',
 created DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer) REFERENCES users(id), FOREIGN KEY(service) REFERENCES services(id),
 FOREIGN KEY(assignee) REFERENCES users(id), INDEX(service,status)
) ENGINE=InnoDB;
CREATE TABLE messages (
 id INT PRIMARY KEY AUTO_INCREMENT, booking INT NOT NULL, sender INT NOT NULL,
 channel ENUM('message','call') NOT NULL, body TEXT NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(booking) REFERENCES bookings(id), FOREIGN KEY(sender) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE debts (
 id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(150) NOT NULL, amount INT UNSIGNED NOT NULL, due DATE NOT NULL, settled BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB;
CREATE TABLE ledger (
 id INT PRIMARY KEY AUTO_INCREMENT, kind ENUM('payment','refund','income','expense','salary','settlement') NOT NULL,
 amount INT UNSIGNED NOT NULL CHECK(amount>0), booking INT, staff INT, paid_until DATE, debt INT UNIQUE,
 actor INT NOT NULL, note TEXT NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(booking) REFERENCES bookings(id), FOREIGN KEY(staff) REFERENCES users(id),
 FOREIGN KEY(debt) REFERENCES debts(id), FOREIGN KEY(actor) REFERENCES users(id), INDEX(created)
) ENGINE=InnoDB;
CREATE TABLE audit (
 id BIGINT PRIMARY KEY AUTO_INCREMENT, actor INT, dept INT, event VARCHAR(60) NOT NULL,
 target INT, source_hash CHAR(64) NOT NULL, created DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(actor) REFERENCES users(id), FOREIGN KEY(dept) REFERENCES departments(id), INDEX(source_hash,event,created)
) ENGINE=InnoDB;
CREATE VIEW balances AS SELECT b.*,s.dept,s.name,s.fa,u.name AS client,u.phone,
 COALESCE((SELECT SUM(IF(l.kind='payment',l.amount,-l.amount)) FROM ledger l WHERE l.booking=b.id),0) AS paid
 FROM bookings b JOIN services s ON b.service=s.id JOIN users u ON b.customer=u.id;

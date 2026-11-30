CREATE DATABASE IF NOT EXISTS prestamos_bth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE prestamos_bth;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 full_name VARCHAR(120) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(30) NOT NULL UNIQUE,
 full_name VARCHAR(150) NOT NULL,
 course VARCHAR(50) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS materials (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(30) NOT NULL UNIQUE,
 name VARCHAR(150) NOT NULL,
 category ENUM('Biblioteca','Laboratorio') NOT NULL,
 description VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS loans (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 material_id INT NOT NULL,
 loan_date DATE NOT NULL,
 due_date DATE NOT NULL,
 return_date DATE NULL,
 status ENUM('Prestado','Devuelto') NOT NULL DEFAULT 'Prestado',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_loan_student FOREIGN KEY(student_id) REFERENCES students(id),
 CONSTRAINT fk_loan_material FOREIGN KEY(material_id) REFERENCES materials(id)
);

-- Usuario inicial: admin / admin123
INSERT INTO users(username,password_hash,full_name)
VALUES ('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','Administrador')
ON DUPLICATE KEY UPDATE username=username;

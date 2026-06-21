CREATE DATABASE IF NOT EXISTS banco_biometrico
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE banco_biometrico;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    sexo ENUM('M', 'F', 'Otro') NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(12, 2) DEFAULT 100.00,
    biometric_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    merchant_name VARCHAR(120) DEFAULT NULL,
    biometric_score DECIMAL(6, 2) DEFAULT NULL,
    status VARCHAR(30) DEFAULT 'pendiente',
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (receiver_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS merchant_affiliations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    merchant_name VARCHAR(120) NOT NULL,
    cedula VARCHAR(20) NOT NULL,
    account_number VARCHAR(60) NOT NULL,
    status VARCHAR(30) DEFAULT 'afiliado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_merchant_cedula (merchant_name, cedula)
);

INSERT INTO users (cedula, nombre, correo, sexo, username, password, balance)
VALUES
('V-10000001', 'Cliente Demo', 'cliente@demo.test', 'Otro', 'cliente', '$2y$12$B8MSvHy9KelVjS66rLR35uLFoM3mDCKN1CsQlee/lY/46lqHaHYPi', 3460.67),
('V-20000002', 'Comercio Demo', 'comercio@demo.test', 'Otro', 'comercio', '$2y$12$B8MSvHy9KelVjS66rLR35uLFoM3mDCKN1CsQlee/lY/46lqHaHYPi', 850.00)
ON DUPLICATE KEY UPDATE cedula = VALUES(cedula);

INSERT INTO transactions (sender_id, receiver_id, amount, merchant_name, biometric_score, status)
SELECT u.id, c.id, 6.25, 'Cafeteria', 97.30, 'aprobada'
FROM users u, users c
WHERE u.username = 'cliente'
  AND c.username = 'comercio'
  AND NOT EXISTS (
      SELECT 1
      FROM transactions t
      WHERE t.sender_id = u.id
        AND t.receiver_id = c.id
        AND t.amount = 6.25
        AND t.merchant_name = 'Cafeteria'
  );

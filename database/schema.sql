CREATE DATABASE IF NOT EXISTS kourawel_exchanger
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE kourawel_exchanger;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone_number VARCHAR(20) DEFAULT NULL,
    country VARCHAR(100) DEFAULT NULL,
    country_code VARCHAR(3) DEFAULT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    profile_picture_url VARCHAR(500) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    email_verified TINYINT(1) NOT NULL DEFAULT 0,
    phone_verified TINYINT(1) NOT NULL DEFAULT 0,
    remember_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    user_country_code VARCHAR(3) NOT NULL,
    recipient_country_code VARCHAR(3) NOT NULL,
    recipient_phone_number VARCHAR(20) NOT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    amount_local DECIMAL(12,2) NOT NULL,
    currency_local VARCHAR(3) NOT NULL,
    amount_usd DECIMAL(12,2) NOT NULL,
    transaction_fee DECIMAL(12,2) DEFAULT 0.00,
    payment_method ENUM('mobileMoney','creditCard','bankTransfer') NOT NULL,
    mobile_money_provider VARCHAR(100) DEFAULT NULL,
    bank_transfer_provider VARCHAR(100) DEFAULT NULL,
    status ENUM('pending','confirmed','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
    processed_by_payment_api_at TIMESTAMP NULL DEFAULT NULL,
    confirmed_by_agent_b_at TIMESTAMP NULL DEFAULT NULL,
    agent_a_id INT UNSIGNED DEFAULT NULL,
    agent_b_id INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_a_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (agent_b_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE exchange_rates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    currency_code VARCHAR(3) NOT NULL UNIQUE,
    rate_to_usd DECIMAL(12,6) NOT NULL,
    source VARCHAR(100) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE fees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_country_code VARCHAR(3) NOT NULL,
    recipient_country_code VARCHAR(3) NOT NULL,
    fee DECIMAL(5,2) NOT NULL,
    UNIQUE KEY uq_corridor (sender_country_code, recipient_country_code),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE countries (
    code VARCHAR(3) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dial_code VARCHAR(10) DEFAULT NULL,
    currency VARCHAR(3) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE INDEX idx_transactions_user_id ON transactions(user_id);
CREATE INDEX idx_transactions_status ON transactions(status);
CREATE INDEX idx_transactions_agent_a ON transactions(agent_a_id);
CREATE INDEX idx_transactions_agent_b ON transactions(agent_b_id);

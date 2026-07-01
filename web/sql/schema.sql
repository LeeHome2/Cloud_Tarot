-- Cloud Tarot DB schema for new/local initialization.
-- Do not run this as an automatic migration against an existing production DB.

CREATE DATABASE IF NOT EXISTS cloud_taro
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cloud_taro;

CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    name        VARCHAR(50) NOT NULL,
    birth_date  DATE NOT NULL,
    gender      ENUM('M','F','OTHER') NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS daily_readings (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    reading_date DATE NOT NULL,
    cards        JSON NOT NULL,
    result       TEXT NOT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_daily_user_date (user_id, reading_date),
    INDEX idx_daily_user_created (user_id, created_at),
    CONSTRAINT fk_daily_readings_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS topic_readings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    topic       ENUM('love','career','study','relationship','money','health') NOT NULL,
    question    TEXT,
    cards       JSON NOT NULL,
    result      TEXT NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_topic_user_created (user_id, created_at),
    INDEX idx_topic_user_topic (user_id, topic),
    CONSTRAINT fk_topic_readings_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

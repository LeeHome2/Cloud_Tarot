-- ===== 클라우드 타로 DB 스키마 (MySQL) =====
-- 네이버 클라우드 MySQL에서 실행.

CREATE DATABASE IF NOT EXISTS cloud_taro
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cloud_taro;

-- 사용자 (인증: 이름/아이디/비밀번호 + 생년월일/성별)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- password_hash() 결과 저장
    name        VARCHAR(50)  NOT NULL,
    birth_date  DATE         NOT NULL,          -- YYYY-MM-DD (필수)
    gender      ENUM('M','F','OTHER') NOT NULL, -- 필수
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP
);

-- 오늘의 타로 (하루 1회: user_id+reading_date 유니크)
CREATE TABLE IF NOT EXISTS daily_readings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT      NOT NULL,
    reading_date  DATE     NOT NULL,
    cards         VARCHAR(500) NOT NULL,        -- 뽑힌 카드(콤마 구분 문자열)
    result        TEXT     NOT NULL,            -- LLM 생성 해석
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_user_date (user_id, reading_date),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 주제별 타로
CREATE TABLE IF NOT EXISTS topic_readings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT  NOT NULL,
    topic       ENUM('love','career','study','relationship','money','health') NOT NULL,
    question    TEXT,
    cards       VARCHAR(500) NOT NULL,          -- 뽑힌 카드(콤마 구분 문자열)
    result      TEXT NOT NULL,                  -- LLM 생성 해석
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_created (user_id, created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 앱 전용 DB 계정 예시(보안: 최소 권한)
-- CREATE USER 'taro'@'%' IDENTIFIED BY '강력한비밀번호';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON cloud_taro.* TO 'taro'@'%';
-- FLUSH PRIVILEGES;

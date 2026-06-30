-- ===== 클라우드 타로 DB 스키마 (MySQL) =====
-- 네이버 클라우드 MySQL에서 실행.

CREATE DATABASE IF NOT EXISTS cloud_taro
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cloud_taro;

-- 사용자 (간단 인증: 이름/아이디/비밀번호)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- password_hash() 결과 저장
    name        VARCHAR(50)  NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP
);

-- 상담 기록
CREATE TABLE IF NOT EXISTS readings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    type        VARCHAR(20)  NOT NULL,          -- 'daily' | 'topic'
    topic       VARCHAR(30),                    -- 주제별일 때 (love/career/...)
    question    TEXT,                           -- 사용자 질문 (선택)
    cards       VARCHAR(255),                   -- 뽑힌 카드명 (예: "The Star, The Moon")
    result      TEXT         NOT NULL,          -- LLM 생성 해석
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_created (user_id, created_at),
    CONSTRAINT fk_readings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 앱 전용 DB 계정 예시(보안: 최소 권한)
-- CREATE USER 'taro'@'%' IDENTIFIED BY '강력한비밀번호';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON cloud_taro.* TO 'taro'@'%';
-- FLUSH PRIVILEGES;

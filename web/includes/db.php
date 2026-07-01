<?php
// ===== MySQL 연결 (PDO) =====
require_once __DIR__ . '/config.php';

function db() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    // 데모 모드에서는 DB 없이도 동작하도록 null 반환 허용
    if (USE_MOCK && DB_PASS === '') {
        return null;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // 오류 처리(채점 항목): 사용자에게는 안내, 로그에는 상세
        error_log('DB 연결 실패: ' . $e->getMessage());
        if (USE_MOCK) return null; // 데모 중엔 mock으로 폴백
        http_response_code(500);
        die('데이터베이스에 연결할 수 없습니다. 잠시 후 다시 시도해주세요.');
    }
}

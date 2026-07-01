<?php
// ===== 클라우드 타로 전역 설정 =====
// 접속정보는 .env(환경변수)에서 읽고, 코드에 하드코딩하지 않음.
// (Docker 환경변수 또는 아래 기본값 사용)

function env($key, $default = null) {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

// ---- MySQL (네이버 클라우드) ----
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'cloud_taro'));
define('DB_USER', env('DB_USER', 'taro'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

// ---- LiteLLM 프록시 (별도 컨테이너) ----
// 예) docker-compose 내부: http://litellm:4000 / 외부: http://[공인IP]:9000
define('LITELLM_BASE',  env('LITELLM_BASE', 'http://localhost:9000'));
define('LITELLM_KEY',   env('LITELLM_KEY', ''));          // UI에서 발급한 Virtual Key
define('LITELLM_MODEL', env('LITELLM_MODEL', 'HCX-005')); // CLOVA Studio 모델
define('LITELLM_TIMEOUT', (int)env('LITELLM_TIMEOUT', '20'));

// ---- 데모 모드 ----
// true 이면 LiteLLM/DB 없이도 동작(임시 더미 해석). 연동 끝나면 false.
define('USE_MOCK', filter_var(env('USE_MOCK', 'true'), FILTER_VALIDATE_BOOLEAN));

// 에러 표시(개발 중). 운영 배포 시 0 으로.
error_reporting(E_ALL);
ini_set('display_errors', env('APP_DEBUG', '1'));
date_default_timezone_set('Asia/Seoul');

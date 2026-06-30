<?php
// ===== 세션 인증 헬퍼 =====
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 로그인 여부
function is_logged_in() {
    return isset($_SESSION['user']);
}

// 현재 사용자 ['id','username','name']
function current_user() {
    return $_SESSION['user'] ?? null;
}

// 보호 페이지 진입 가드 — 비로그인 시 로그인으로
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// 회원가입 처리: 성공 시 user 배열, 실패 시 에러 메시지 문자열
function do_signup($username, $password, $name) {
    $username = trim($username); $name = trim($name);
    if ($username === '' || $password === '' || $name === '') {
        return '모든 항목을 입력해주세요.';
    }
    $pdo = db();
    if ($pdo === null) {
        // 데모 모드: 세션에만 저장
        return login_session(['id' => 0, 'username' => $username, 'name' => $name]);
    }
    // 중복 확인
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) return '이미 사용 중인 아이디입니다.';

    $hash = password_hash($password, PASSWORD_DEFAULT); // 비밀번호 해시 저장(보안)
    $stmt = $pdo->prepare('INSERT INTO users (username, password, name) VALUES (?,?,?)');
    $stmt->execute([$username, $hash, $name]);
    $id = (int)$pdo->lastInsertId();
    return login_session(['id' => $id, 'username' => $username, 'name' => $name]);
}

// 로그인 처리: 성공 시 user 배열, 실패 시 에러 문자열
function do_login($username, $password) {
    $username = trim($username);
    if ($username === '' || $password === '') return '아이디와 비밀번호를 입력해주세요.';
    $pdo = db();
    if ($pdo === null) {
        // 데모 모드: 아무 값이나 통과
        return login_session(['id' => 0, 'username' => $username, 'name' => $username]);
    }
    $stmt = $pdo->prepare('SELECT id, username, password, name FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($password, $row['password'])) {
        return '아이디 또는 비밀번호가 올바르지 않습니다.';
    }
    return login_session(['id' => (int)$row['id'], 'username' => $row['username'], 'name' => $row['name']]);
}

// 세션에 사용자 저장 후 배열 반환
function login_session($user) {
    $_SESSION['user'] = $user;
    return $user;
}

function do_logout() {
    $_SESSION = [];
    session_destroy();
}

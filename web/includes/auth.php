<?php
// ===== 세션 인증 헬퍼 =====
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * 회원가입 처리: 성공 시 user 배열, 실패 시 에러 메시지 문자열
 * birth_date: "YYYY-MM-DD", gender: "M"|"F"|"OTHER"
 */
function do_signup($username, $password, $name, $birth_date = '', $gender = '') {
    $username   = trim($username);
    $name       = trim($name);
    $birth_date = trim($birth_date);
    $gender     = strtoupper(trim($gender));

    if ($username === '' || $password === '' || $name === '') {
        return '모든 항목을 입력해주세요.';
    }
    if ($birth_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth_date)) {
        return '생년월일 형식이 올바르지 않습니다. (YYYY-MM-DD)';
    }
    $allowedGenders = ['M', 'F', 'OTHER', ''];
    if (!in_array($gender, $allowedGenders, true)) {
        return '성별 값이 올바르지 않습니다.';
    }

    $pdo = db();
    if ($pdo === null) {
        return login_session(['id' => 0, 'username' => $username, 'name' => $name]);
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) return '이미 사용 중인 아이디입니다.';

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password, name, birth_date, gender)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $username,
        $hash,
        $name,
        $birth_date !== '' ? $birth_date : null,
        $gender !== '' ? $gender : null,
    ]);
    $id = (int)$pdo->lastInsertId();
    return login_session(['id' => $id, 'username' => $username, 'name' => $name]);
}

function do_login($username, $password) {
    $username = trim($username);
    if ($username === '' || $password === '') return '아이디와 비밀번호를 입력해주세요.';
    $pdo = db();
    if ($pdo === null) {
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

function login_session($user) {
    $_SESSION['user'] = $user;
    return $user;
}

function do_logout() {
    $_SESSION = [];
    session_destroy();
}

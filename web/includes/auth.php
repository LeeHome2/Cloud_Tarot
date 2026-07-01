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
function do_signup($username, $password, $name, $birth_date = '', $gender = '') {
    $username = trim($username);
    $name = trim($name);
    $birth_date = trim($birth_date);
    $gender = strtoupper(trim($gender));

    if ($username === '' || $password === '' || $name === '' || $birth_date === '' || $gender === '') {
        return '모든 항목을 입력해주세요.';
    }
    if (!is_valid_birth_date($birth_date)) {
        return '생년월일은 YYYY-MM-DD 형식의 올바른 날짜여야 합니다.';
    }
    if (!in_array($gender, ['M', 'F', 'OTHER'], true)) {
        return '성별 값이 올바르지 않습니다.';
    }

    $pdo = db();
    if ($pdo === null) {
        // 데모 모드: 세션에만 저장
        return login_session(['id' => 0, 'username' => $username, 'name' => $name, 'birth_date' => $birth_date, 'gender' => $gender]);
    }
    // 중복 확인
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) return '이미 사용 중인 아이디입니다.';

    $hash = password_hash($password, PASSWORD_DEFAULT); // 비밀번호 해시 저장(보안)
    $stmt = $pdo->prepare('INSERT INTO users (username, password, name, birth_date, gender) VALUES (?,?,?,?,?)');
    $stmt->execute([$username, $hash, $name, $birth_date, $gender]);
    $id = (int)$pdo->lastInsertId();
    return login_session(['id' => $id, 'username' => $username, 'name' => $name, 'birth_date' => $birth_date, 'gender' => $gender]);
}

function is_valid_birth_date($birth_date) {
    $dt = DateTime::createFromFormat('Y-m-d', $birth_date);

    return $dt !== false && $dt->format('Y-m-d') === $birth_date;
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
    $stmt = $pdo->prepare('SELECT id, username, password, name, birth_date, gender FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($password, $row['password'])) {
        return '아이디 또는 비밀번호가 올바르지 않습니다.';
    }
    return login_session([
        'id' => (int)$row['id'],
        'username' => $row['username'],
        'name' => $row['name'],
        'birth_date' => $row['birth_date'],
        'gender' => $row['gender'],
    ]);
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

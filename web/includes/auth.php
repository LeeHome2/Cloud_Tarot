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

    // birth_date, gender 는 DB에서 NOT NULL 이므로 필수 입력
    if ($username === '' || $password === '' || $name === '' || $birth_date === '' || $gender === '') {
        return '모든 항목을 입력해주세요.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth_date)) {
        return '생년월일 형식이 올바르지 않습니다. (YYYY-MM-DD)';
    }
    $allowedGenders = ['M', 'F', 'OTHER'];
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
    $stmt->execute([$username, $hash, $name, $birth_date, $gender]);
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

/**
 * 회원정보 수정: 성공 시 true, 실패 시 에러 메시지 문자열
 * 아이디/이름/생년월일/성별 수정 (아이디는 본인 제외 중복검사)
 */
function do_update_profile($userId, $username, $name, $birth_date, $gender) {
    $username   = trim($username);
    $name       = trim($name);
    $birth_date = trim($birth_date);
    $gender     = strtoupper(trim($gender));

    if ($username === '' || $name === '' || $birth_date === '' || $gender === '') {
        return '모든 항목을 입력해주세요.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth_date)) {
        return '생년월일 형식이 올바르지 않습니다. (YYYY-MM-DD)';
    }
    if (!in_array($gender, ['M', 'F', 'OTHER'], true)) {
        return '성별 값이 올바르지 않습니다.';
    }

    $pdo = db();
    if ($pdo === null) {
        return '데모 모드에서는 회원정보를 수정할 수 없습니다.';
    }

    // 아이디 중복검사 (본인 제외)
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id <> ?');
    $stmt->execute([$username, $userId]);
    if ($stmt->fetch()) return '이미 사용 중인 아이디입니다.';

    $stmt = $pdo->prepare(
        'UPDATE users SET username = ?, name = ?, birth_date = ?, gender = ? WHERE id = ?'
    );
    $stmt->execute([$username, $name, $birth_date, $gender, $userId]);

    // 세션 갱신(헤더 표시 즉시 반영)
    $_SESSION['user']['username'] = $username;
    $_SESSION['user']['name']     = $name;
    return true;
}

/**
 * 비밀번호 변경: 성공 시 true, 실패 시 에러 메시지 문자열
 * 현재 비밀번호를 확인한 뒤 새 비밀번호를 해시로 저장
 */
function do_change_password($userId, $currentPw, $newPw) {
    if ($currentPw === '' || $newPw === '') {
        return '현재 비밀번호와 새 비밀번호를 입력해주세요.';
    }
    $pdo = db();
    if ($pdo === null) {
        return '데모 모드에서는 비밀번호를 변경할 수 없습니다.';
    }

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($currentPw, $row['password'])) {
        return '현재 비밀번호가 올바르지 않습니다.';
    }

    $hash = password_hash($newPw, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->execute([$hash, $userId]);
    return true;
}

/**
 * 회원탈퇴: 성공 시 true, 실패 시 에러 메시지 문자열
 * 비밀번호 확인 후 삭제(연결된 readings 는 FK ON DELETE CASCADE 로 자동 삭제)
 */
function do_delete_account($userId, $password) {
    if ($password === '') return '비밀번호를 입력해주세요.';
    $pdo = db();
    if ($pdo === null) {
        return '데모 모드에서는 회원탈퇴를 할 수 없습니다.';
    }

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($password, $row['password'])) {
        return '비밀번호가 올바르지 않습니다.';
    }

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    do_logout();
    return true;
}

function login_session($user) {
    $_SESSION['user'] = $user;
    return $user;
}

function do_logout() {
    $_SESSION = [];
    session_destroy();
}

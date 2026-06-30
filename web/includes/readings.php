<?php
// ===== 상담 기록 DB 액세스 (readings 테이블) =====
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// 기록 저장 → 저장된 id 반환. DB 없으면 세션에 임시 저장(데모).
function save_reading($type, $topic, $question, $cards, $result) {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();
    if ($pdo === null) {
        $_SESSION['mock_readings'] = $_SESSION['mock_readings'] ?? [];
        $id = count($_SESSION['mock_readings']) + 1;
        $_SESSION['mock_readings'][] = [
            'id' => $id, 'user_id' => $uid, 'type' => $type, 'topic' => $topic,
            'question' => $question, 'cards' => $cards, 'result' => $result,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        return $id;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO readings (user_id, type, topic, question, cards, result) VALUES (?,?,?,?,?,?)'
    );
    $stmt->execute([$uid, $type, $topic, $question, $cards, $result]);
    return (int)$pdo->lastInsertId();
}

// 목록 조회 (최신순). $filter = 'all'|'daily'|'topic'
function get_readings($filter = 'all') {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();
    if ($pdo === null) {
        $list = array_reverse($_SESSION['mock_readings'] ?? []);
        if ($filter !== 'all') $list = array_values(array_filter($list, fn($r) => $r['type'] === $filter));
        return $list;
    }
    $sql = 'SELECT * FROM readings WHERE user_id = ?';
    $params = [$uid];
    if ($filter !== 'all') { $sql .= ' AND type = ?'; $params[] = $filter; }
    $sql .= ' ORDER BY created_at DESC, id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// 오늘(당일) 이미 뽑은 '오늘의 타로' 1건 — 없으면 null
function get_today_daily() {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();
    if ($pdo === null) {
        $today = date('Y-m-d');
        foreach (array_reverse($_SESSION['mock_readings'] ?? []) as $r) {
            if ($r['type'] === 'daily' && substr($r['created_at'], 0, 10) === $today) return $r;
        }
        return null;
    }
    $stmt = $pdo->prepare(
        "SELECT * FROM readings WHERE user_id = ? AND type = 'daily' AND DATE(created_at) = CURDATE() ORDER BY id DESC LIMIT 1"
    );
    $stmt->execute([$uid]);
    return $stmt->fetch() ?: null;
}

// 단건 조회 (본인 것만)
function get_reading($id) {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();
    if ($pdo === null) {
        foreach (($_SESSION['mock_readings'] ?? []) as $r) if ($r['id'] == $id) return $r;
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM readings WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $uid]);
    return $stmt->fetch() ?: null;
}

<?php
// ===== 상담 기록 DB 액세스 (daily_readings / topic_readings 테이블) =====
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

/**
 * 기록 저장 → 저장된 id 반환.
 * $type = 'daily' → daily_readings
 * $type = 'topic' → topic_readings
 */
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

    if ($type === 'daily') {
        $stmt = $pdo->prepare(
            'INSERT INTO daily_readings (user_id, reading_date, cards, result)
             VALUES (?, CURDATE(), ?, ?)'
        );
        $stmt->execute([$uid, $cards, $result]);
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO topic_readings (user_id, topic, question, cards, result)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$uid, $topic, $question, $cards, $result]);
    }
    return (int)$pdo->lastInsertId();
}

/**
 * 목록 조회 (최신순). $filter = 'all'|'daily'|'topic'
 * daily_readings 와 topic_readings 를 UNION 해서 통일된 형태로 반환.
 */
function get_readings($filter = 'all') {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();

    if ($pdo === null) {
        $list = array_reverse($_SESSION['mock_readings'] ?? []);
        if ($filter !== 'all') {
            $list = array_values(array_filter($list, fn($r) => $r['type'] === $filter));
        }
        return $list;
    }

    $dailySql = "SELECT id, 'daily' AS type, NULL AS topic, NULL AS question,
                        cards, result, created_at
                 FROM daily_readings WHERE user_id = ?";
    $topicSql = "SELECT id, 'topic' AS type, topic, question,
                        cards, result, created_at
                 FROM topic_readings WHERE user_id = ?";

    if ($filter === 'daily') {
        $sql    = "$dailySql ORDER BY created_at DESC, id DESC";
        $params = [$uid];
    } elseif ($filter === 'topic') {
        $sql    = "$topicSql ORDER BY created_at DESC, id DESC";
        $params = [$uid];
    } else {
        $sql    = "($dailySql) UNION ALL ($topicSql) ORDER BY created_at DESC, id DESC";
        $params = [$uid, $uid];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * 오늘(당일) 이미 뽑은 '오늘의 타로' 1건 — 없으면 null (캐시 히트 확인용)
 */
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
        "SELECT id, 'daily' AS type, NULL AS topic, NULL AS question,
                cards, result, created_at
         FROM daily_readings
         WHERE user_id = ? AND reading_date = CURDATE()
         LIMIT 1"
    );
    $stmt->execute([$uid]);
    return $stmt->fetch() ?: null;
}

/**
 * 단건 조회 (본인 것만) — daily/topic 양쪽에서 검색
 */
function get_reading($id) {
    $user = current_user();
    $uid  = $user['id'] ?? 0;
    $pdo  = db();

    if ($pdo === null) {
        foreach (($_SESSION['mock_readings'] ?? []) as $r) {
            if ($r['id'] == $id) return $r;
        }
        return null;
    }

    // daily_readings 먼저 조회
    $stmt = $pdo->prepare(
        "SELECT id, 'daily' AS type, NULL AS topic, NULL AS question,
                cards, result, created_at
         FROM daily_readings WHERE id = ? AND user_id = ? LIMIT 1"
    );
    $stmt->execute([$id, $uid]);
    $row = $stmt->fetch();
    if ($row) return $row;

    // topic_readings 조회
    $stmt = $pdo->prepare(
        "SELECT id, 'topic' AS type, topic, question,
                cards, result, created_at
         FROM topic_readings WHERE id = ? AND user_id = ? LIMIT 1"
    );
    $stmt->execute([$id, $uid]);
    return $stmt->fetch() ?: null;
}

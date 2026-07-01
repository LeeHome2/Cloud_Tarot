<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

function allowed_topic_codes()
{
    return ['love', 'career', 'study', 'relationship', 'money', 'health'];
}

function normalize_topic_code(string $value): ?string
{
    $value = trim($value);
    $lower = strtolower($value);

    if (in_array($lower, allowed_topic_codes(), true)) {
        return $lower;
    }

    $map = [
        '연애' => 'love',
        '진로' => 'career',
        '취업·진로' => 'career',
        '취업ㆍ진로' => 'career',
        '학업' => 'study',
        '인간관계' => 'relationship',
        '금전' => 'money',
        '건강' => 'health',
    ];

    return $map[$value] ?? null;
}

if (!function_exists('topic_label')) {
    function topic_label(string $topic): string
    {
        $map = [
            'love' => '연애',
            'career' => '진로',
            'study' => '학업',
            'relationship' => '인간관계',
            'money' => '금전',
            'health' => '건강',
        ];

        return $map[$topic] ?? $topic;
    }
}

function reading_user_id(): int
{
    $user = current_user();

    return (int)($user['id'] ?? 0);
}

function cards_to_array($cards): array
{
    if (is_array($cards)) {
        return array_values(array_filter($cards, static fn($card) => $card !== null && $card !== ''));
    }

    $cards = trim((string)$cards);
    if ($cards === '') {
        return [];
    }

    $decoded = json_decode($cards, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        return array_values(array_filter($decoded, static fn($card) => $card !== null && $card !== ''));
    }

    return array_values(array_filter(array_map('trim', explode(',', $cards))));
}

function cards_to_json(array $cards): string
{
    return json_encode(array_values($cards), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function normalize_reading_row(?array $row): ?array
{
    if ($row === null) {
        return null;
    }

    $row['cards'] = cards_to_array($row['cards'] ?? []);

    return $row;
}

function reading_cards(array $reading): array
{
    return cards_to_array($reading['cards'] ?? []);
}

function mock_readings(): array
{
    return $_SESSION['mock_readings'] ?? [];
}

function save_mock_reading(array $row): int
{
    $_SESSION['mock_readings'] = $_SESSION['mock_readings'] ?? [];
    $row['id'] = count($_SESSION['mock_readings']) + 1;
    $row['created_at'] = $row['created_at'] ?? date('Y-m-d H:i:s');
    $_SESSION['mock_readings'][] = $row;

    return (int)$row['id'];
}

function save_daily_reading(array $cards, string $result): int
{
    $uid = reading_user_id();
    $readingDate = date('Y-m-d');
    $pdo = db();

    if ($pdo === null) {
        foreach (array_reverse(mock_readings()) as $row) {
            if (($row['type'] ?? '') === 'daily'
                && (int)($row['user_id'] ?? 0) === $uid
                && ($row['reading_date'] ?? '') === $readingDate) {
                return (int)$row['id'];
            }
        }

        return save_mock_reading([
            'user_id' => $uid,
            'type' => 'daily',
            'topic' => null,
            'question' => null,
            'reading_date' => $readingDate,
            'cards' => cards_to_array($cards),
            'result' => $result,
        ]);
    }

    $existing = find_daily_by_date($pdo, $uid, $readingDate);
    if ($existing !== null) {
        return (int)$existing['id'];
    }

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO daily_readings (user_id, reading_date, cards, result)
             VALUES (:user_id, :reading_date, :cards, :result)'
        );
        $stmt->execute([
            ':user_id' => $uid,
            ':reading_date' => $readingDate,
            ':cards' => cards_to_json($cards),
            ':result' => $result,
        ]);

        return (int)$pdo->lastInsertId();
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $existing = find_daily_by_date($pdo, $uid, $readingDate);
            if ($existing !== null) {
                return (int)$existing['id'];
            }
        }

        throw $e;
    }
}

function save_topic_reading(string $topic, ?string $question, array $cards, string $result): int
{
    $topic = normalize_topic_code($topic) ?? '';
    if ($topic === '') {
        throw new InvalidArgumentException('지원하지 않는 타로 주제입니다.');
    }

    $uid = reading_user_id();
    $pdo = db();

    if ($pdo === null) {
        return save_mock_reading([
            'user_id' => $uid,
            'type' => 'topic',
            'topic' => $topic,
            'question' => $question,
            'reading_date' => null,
            'cards' => cards_to_array($cards),
            'result' => $result,
        ]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO topic_readings (user_id, topic, question, cards, result)
         VALUES (:user_id, :topic, :question, :cards, :result)'
    );
    $stmt->execute([
        ':user_id' => $uid,
        ':topic' => $topic,
        ':question' => $question,
        ':cards' => cards_to_json($cards),
        ':result' => $result,
    ]);

    return (int)$pdo->lastInsertId();
}

function save_reading($type, $topic, $question, $cards, $result)
{
    if ($type === 'daily') {
        return save_daily_reading(cards_to_array($cards), (string)$result);
    }

    if ($type === 'topic') {
        return save_topic_reading((string)$topic, $question, cards_to_array($cards), (string)$result);
    }

    throw new InvalidArgumentException('지원하지 않는 상담 유형입니다.');
}

function get_today_daily(): ?array
{
    $uid = reading_user_id();
    $readingDate = date('Y-m-d');
    $pdo = db();

    if ($pdo === null) {
        foreach (array_reverse(mock_readings()) as $row) {
            if (($row['type'] ?? '') === 'daily'
                && (int)($row['user_id'] ?? 0) === $uid
                && ($row['reading_date'] ?? '') === $readingDate) {
                return normalize_reading_row($row);
            }
        }

        return null;
    }

    return normalize_reading_row(find_daily_by_date($pdo, $uid, $readingDate));
}

function get_readings($filter = 'all'): array
{
    $filter = in_array($filter, ['all', 'daily', 'topic'], true) ? $filter : 'all';
    $uid = reading_user_id();
    $pdo = db();

    if ($pdo === null) {
        $rows = array_values(array_filter(mock_readings(), static function ($row) use ($filter, $uid) {
            if ((int)($row['user_id'] ?? 0) !== $uid) {
                return false;
            }

            return $filter === 'all' || ($row['type'] ?? '') === $filter;
        }));
        $rows = array_map('normalize_reading_row', $rows);
        sort_readings_latest_first($rows);

        return $rows;
    }

    $rows = [];
    if ($filter === 'all' || $filter === 'daily') {
        $stmt = $pdo->prepare(
            "SELECT 'daily' AS type, id, user_id, NULL AS topic, NULL AS question,
                    reading_date, cards, result, created_at
             FROM daily_readings
             WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $uid]);
        $rows = array_merge($rows, $stmt->fetchAll());
    }

    if ($filter === 'all' || $filter === 'topic') {
        $stmt = $pdo->prepare(
            "SELECT 'topic' AS type, id, user_id, topic, question,
                    NULL AS reading_date, cards, result, created_at
             FROM topic_readings
             WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $uid]);
        $rows = array_merge($rows, $stmt->fetchAll());
    }

    $rows = array_map('normalize_reading_row', $rows);
    sort_readings_latest_first($rows);

    return $rows;
}

function get_reading($type, $id = null): ?array
{
    if ($id === null) {
        $id = (int)$type;
        $type = '';
    } else {
        $id = (int)$id;
        $type = (string)$type;
    }

    if ($id <= 0) {
        return null;
    }

    $uid = reading_user_id();
    $pdo = db();

    if ($pdo === null) {
        foreach (mock_readings() as $row) {
            if ((int)($row['id'] ?? 0) === $id
                && (int)($row['user_id'] ?? 0) === $uid
                && ($type === '' || ($row['type'] ?? '') === $type)) {
                return normalize_reading_row($row);
            }
        }

        return null;
    }

    if ($type === 'daily') {
        return normalize_reading_row(find_daily_by_id($pdo, $uid, $id));
    }

    if ($type === 'topic') {
        return normalize_reading_row(find_topic_by_id($pdo, $uid, $id));
    }

    return normalize_reading_row(find_daily_by_id($pdo, $uid, $id))
        ?: normalize_reading_row(find_topic_by_id($pdo, $uid, $id));
}

function find_daily_by_date(PDO $pdo, int $uid, string $readingDate): ?array
{
    $stmt = $pdo->prepare(
        "SELECT 'daily' AS type, id, user_id, NULL AS topic, NULL AS question,
                reading_date, cards, result, created_at
         FROM daily_readings
         WHERE user_id = :user_id AND reading_date = :reading_date
         LIMIT 1"
    );
    $stmt->execute([
        ':user_id' => $uid,
        ':reading_date' => $readingDate,
    ]);
    $row = $stmt->fetch();

    return is_array($row) ? $row : null;
}

function find_daily_by_id(PDO $pdo, int $uid, int $id): ?array
{
    $stmt = $pdo->prepare(
        "SELECT 'daily' AS type, id, user_id, NULL AS topic, NULL AS question,
                reading_date, cards, result, created_at
         FROM daily_readings
         WHERE id = :id AND user_id = :user_id
         LIMIT 1"
    );
    $stmt->execute([
        ':id' => $id,
        ':user_id' => $uid,
    ]);
    $row = $stmt->fetch();

    return is_array($row) ? $row : null;
}

function find_topic_by_id(PDO $pdo, int $uid, int $id): ?array
{
    $stmt = $pdo->prepare(
        "SELECT 'topic' AS type, id, user_id, topic, question,
                NULL AS reading_date, cards, result, created_at
         FROM topic_readings
         WHERE id = :id AND user_id = :user_id
         LIMIT 1"
    );
    $stmt->execute([
        ':id' => $id,
        ':user_id' => $uid,
    ]);
    $row = $stmt->fetch();

    return is_array($row) ? $row : null;
}

function sort_readings_latest_first(array &$rows): void
{
    usort($rows, static function ($a, $b) {
        $timeA = strtotime((string)($a['created_at'] ?? $a['reading_date'] ?? '')) ?: 0;
        $timeB = strtotime((string)($b['created_at'] ?? $b['reading_date'] ?? '')) ?: 0;

        if ($timeA !== $timeB) {
            return $timeB <=> $timeA;
        }

        return (int)($b['id'] ?? 0) <=> (int)($a['id'] ?? 0);
    });
}

<?php
// ===== LiteLLM 호출 + 타로 카드 로직 =====
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/prompts.php';

// 메이저 아르카나 카드 풀 (영문 → 한글)
const CARD_KO = [
    'The Star' => '별', 'The Moon' => '달', 'The Sun' => '태양', 'The World' => '세계',
    'The Magician' => '마법사', 'The High Priestess' => '여사제', 'The Empress' => '여황제',
    'The Emperor' => '황제', 'The Lovers' => '연인', 'The Chariot' => '전차', 'Strength' => '힘',
    'The Hermit' => '은둔자', 'Wheel of Fortune' => '운명의 수레바퀴', 'Justice' => '정의',
    'Temperance' => '절제', 'The Tower' => '탑', 'The Hanged Man' => '매달린 사람',
    'Judgement' => '심판', 'The Fool' => '광대',
];

// 카드 3장 무작위 추출 (영문명 배열)
function draw_cards($n = 3) {
    $pool = array_keys(CARD_KO);
    shuffle($pool);
    return array_slice($pool, 0, $n);
}

function card_ko($name) {
    return CARD_KO[$name] ?? $name;
}

// LiteLLM(OpenAI 호환) 호출 → 해석 텍스트 반환
// $messages = [['role'=>'system','content'=>..], ['role'=>'user','content'=>..]]
function litellm_chat(array $messages) {
    if (USE_MOCK || LITELLM_KEY === '') {
        return mock_interpretation($messages);
    }

    $url = rtrim(LITELLM_BASE, '/') . '/chat/completions';
    $payload = json_encode([
        'model'    => LITELLM_MODEL,
        'messages' => $messages,
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . LITELLM_KEY,
        ],
        CURLOPT_POSTFIELDS     => $payload,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($res === false || $code >= 400) {
        error_log("LiteLLM 호출 실패 (HTTP $code): $err / $res");
        throw new RuntimeException('AI 해석 생성에 실패했습니다. 잠시 후 다시 시도해주세요.');
    }
    $data = json_decode($res, true);
    $text = $data['choices'][0]['message']['content'] ?? null;
    if (!$text) {
        error_log('LiteLLM 응답 파싱 실패: ' . $res);
        throw new RuntimeException('AI 응답을 해석하지 못했습니다.');
    }
    return trim($text);
}

// 데모용 더미 해석 (LiteLLM 미연동 시)
function mock_interpretation(array $messages) {
    $user = '';
    foreach ($messages as $m) if ($m['role'] === 'user') $user = $m['content'];
    return "[데모 응답] 뽑힌 카드의 기운이 긍정적입니다. 지금은 직관을 믿고 한 걸음 내딛기 좋은 시기입니다. "
         . "작은 변화에 마음을 열면 예상치 못한 기회가 찾아올 것입니다. 조급해하지 말고 차분히 흐름을 따라가 보세요.\n"
         . "(LiteLLM 연동 후 config.php의 USE_MOCK=false 로 바꾸면 실제 해석이 표시됩니다.)";
}

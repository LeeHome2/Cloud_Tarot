<?php
// ===== LiteLLM 호출 + 타로 카드 로직 (78장 풀덱, 이미지 기반) =====
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/prompts.php';

// ---- 이미지 경로 ----
define('TAROT_IMG_DIR', __DIR__ . '/../images/tarot');   // 파일시스템
define('TAROT_IMG_WEB', 'images/tarot');                 // 웹 URL prefix

// ---- 카드명 한글 매핑 ----
function tarot_major_ko() {
    return [
        'The Fool' => '광대', 'The Magician' => '마법사', 'The High Priestess' => '여사제',
        'The Empress' => '여황제', 'The Emperor' => '황제', 'The Hierophant' => '교황',
        'The Lovers' => '연인', 'The Chariot' => '전차', 'Strength' => '힘', 'The Hermit' => '은둔자',
        'Wheel of Fortune' => '운명의 수레바퀴', 'Justice' => '정의', 'The Hanged Man' => '매달린 사람',
        'Death' => '죽음', 'Temperance' => '절제', 'The Devil' => '악마', 'The Tower' => '탑',
        'The Star' => '별', 'The Moon' => '달', 'The Sun' => '태양', 'Judgement' => '심판', 'The World' => '세계',
    ];
}
function tarot_rank_ko() {
    return ['ace'=>'에이스','two'=>'2','three'=>'3','four'=>'4','five'=>'5','six'=>'6','seven'=>'7',
            'eight'=>'8','nine'=>'9','ten'=>'10','page'=>'페이지','knight'=>'나이트','queen'=>'퀸','king'=>'킹'];
}
function tarot_suit_ko() {
    return ['cups'=>'컵','pentacles'=>'펜타클','swords'=>'소드','wands'=>'완드'];
}

// 파일명 정규화(오타·대소문자 보정) → 표준 카드명
function normalize_card_name($n) {
    $n = trim(str_replace('Priestress', 'Priestess', $n));   // 파일 오타 보정
    if (stripos($n, ' of ') !== false) {                     // 마이너: "Rank of Suit"
        $parts = preg_split('/\s+of\s+/i', $n);
        if (count($parts) === 2) {
            $n = ucfirst(strtolower($parts[0])) . ' of ' . ucfirst(strtolower($parts[1]));
        }
    }
    return $n;
}

// URL 경로 각 세그먼트 인코딩(공백→%20)
function enc_path($p) {
    return implode('/', array_map('rawurlencode', explode('/', $p)));
}

// 카드 한글명 (메이저는 매핑, 마이너는 "수트 랭크")
function card_ko($name) {
    $major = tarot_major_ko();
    if (isset($major[$name])) return $major[$name];
    if (stripos($name, ' of ') !== false) {
        [$r, $s] = preg_split('/\s+of\s+/i', $name);
        $rk = tarot_rank_ko()[strtolower($r)] ?? $r;
        $sk = tarot_suit_ko()[strtolower($s)] ?? $s;
        return "$sk $rk";
    }
    return $name;
}

// 전체 카드 카탈로그 (이미지 디렉터리 스캔) → [name => ['name','ko','suit','img']]
function tarot_catalog() {
    static $cache = null;
    if ($cache !== null) return $cache;
    $cards = [];
    // 메이저 아르카나
    foreach (glob(TAROT_IMG_DIR . '/Major Arcana/*.jpg') as $f) {
        $base = basename($f, '.jpg');                       // "17. The Star"
        $name = normalize_card_name(preg_replace('/^\d+\.\s*/', '', $base));
        $cards[$name] = ['name'=>$name, 'ko'=>card_ko($name), 'suit'=>'major',
            'img'=>enc_path(TAROT_IMG_WEB . '/Major Arcana/' . basename($f))];
    }
    // 마이너 아르카나
    foreach (['Cups','Pentacles','Swords','Wands'] as $suit) {
        foreach (glob(TAROT_IMG_DIR . '/Minor Arcana/' . $suit . '/*.jpg') as $f) {
            $name = normalize_card_name(basename($f, '.jpg'));
            $cards[$name] = ['name'=>$name, 'ko'=>card_ko($name), 'suit'=>strtolower($suit),
                'img'=>enc_path(TAROT_IMG_WEB . '/Minor Arcana/' . $suit . '/' . basename($f))];
        }
    }
    $cache = $cards;
    return $cards;
}

// 카드 이미지 웹 경로 (없으면 빈 문자열)
function card_image($name) {
    return tarot_catalog()[$name]['img'] ?? '';
}

// 카드 N장 무작위 추출 (표준 카드명 배열)
function draw_cards($n = 3) {
    $cat = tarot_catalog();
    if (empty($cat)) {   // 이미지가 없을 때 폴백
        return array_slice(array_keys(tarot_major_ko()), 0, $n);
    }
    $keys = array_keys($cat);
    shuffle($keys);
    return array_slice($keys, 0, $n);
}

// ---- 카드 렌더 HTML ----
// 뒤집히는 결과 카드(앞=뒷면, 뒤=실제 이미지)
function card_html($name) {
    $img = card_image($name);
    $ko  = htmlspecialchars(card_ko($name));
    $en  = htmlspecialchars($name);
    $face = $img
        ? '<img src="' . $img . '" alt="' . $en . '" class="w-full h-full object-cover"/>'
        : '<div class="w-full h-full flex items-center justify-center"><span class="material-symbols-outlined text-primary text-4xl">star</span></div>';
    return '<div class="tarot-card preflip w-28 h-44">
      <div class="tarot-inner">
        <div class="tarot-face bg-surface-container border border-primary/40 flex items-center justify-center">
          <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span>
        </div>
        <div class="tarot-face tarot-back border border-primary/60" style="box-shadow:0 0 20px rgba(212,175,55,0.4)">
          ' . $face . '
          <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/85 to-transparent px-1 pt-3 pb-1 text-center">
            <span class="text-primary font-headline text-xs leading-tight">' . $ko . '</span>
          </div>
        </div>
      </div></div>';
}

// 작은 카드 썸네일(기록/상세용)
function card_mini_html($name, $cls = 'w-14 h-20') {
    $img = card_image($name);
    $ko  = htmlspecialchars(card_ko($name));
    $en  = htmlspecialchars($name);
    $inner = $img
        ? '<img src="' . $img . '" alt="' . $en . '" class="w-full h-full object-cover"/>'
        : '<div class="w-full h-full flex items-center justify-center"><span class="material-symbols-outlined text-primary/70 text-base">auto_awesome</span></div>';
    return '<div class="' . $cls . ' rounded-lg overflow-hidden border border-primary/30 bg-surface-container relative" title="' . $ko . '">' . $inner . '</div>';
}

// ===== LiteLLM(OpenAI 호환) 호출 → 해석 텍스트 =====
function build_litellm_chat_url(string $baseUrl): string {
    $baseUrl = rtrim($baseUrl, '/');

    if (str_ends_with($baseUrl, '/v1')) {
        return $baseUrl . '/chat/completions';
    }

    return $baseUrl . '/v1/chat/completions';
}

function litellm_chat(array $messages) {
    if (USE_MOCK || LITELLM_KEY === '') {
        return mock_interpretation($messages);
    }

    if (!function_exists('curl_init')) {
        error_log('LiteLLM call skipped: PHP cURL extension is not available.');
        return mock_interpretation($messages);
    }

    $url = build_litellm_chat_url((string)LITELLM_BASE);
    $payload = json_encode(['model' => LITELLM_MODEL, 'messages' => $messages], JSON_UNESCAPED_UNICODE);
    if ($payload === false) {
        error_log('LiteLLM payload JSON encode failed.');
        return mock_interpretation($messages);
    }
    $timeout = max(1, (int)(defined('LITELLM_TIMEOUT') ? LITELLM_TIMEOUT : 20));

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_CONNECTTIMEOUT => min(10, $timeout),
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Authorization: Bearer ' . LITELLM_KEY],
        CURLOPT_POSTFIELDS     => $payload,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($res === false || $code >= 400) {
        error_log("LiteLLM 호출 실패 (HTTP $code): $err / $res");
        return mock_interpretation($messages);
    }
    $data = json_decode($res, true);
    $text = $data['choices'][0]['message']['content'] ?? null;
    if (!$text) {
        error_log('LiteLLM 응답 파싱 실패: ' . $res);
        return mock_interpretation($messages);
    }
    return trim($text);
}

// 데모용 더미 해석
function mock_interpretation(array $messages) {
    return "[데모 응답] 뽑힌 카드의 기운이 긍정적입니다. 지금은 직관을 믿고 한 걸음 내딛기 좋은 시기입니다. "
         . "작은 변화에 마음을 열면 예상치 못한 기회가 찾아올 것입니다. 조급해하지 말고 차분히 흐름을 따라가 보세요.\n"
         . "(LiteLLM 연동 후 config.php의 USE_MOCK=false 로 바꾸면 실제 해석이 표시됩니다.)";
}

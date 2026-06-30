<?php
// ===== 타로 해석 프롬프트 (프롬프트 담당이 이 파일만 튜닝) =====
// LiteLLM에 보낼 system / user 메시지를 구성한다.

// 주제 코드 → 한글 라벨
function topic_label($code) {
    $map = [
        'love' => '연애운', 'career' => '취업·진로', 'study' => '학업운',
        'money' => '금전운', 'health' => '건강운', 'relationship' => '인간관계',
    ];
    return $map[$code] ?? $code;
}

// 공통 시스템 프롬프트(타로 상담가 페르소나)
function tarot_system_prompt() {
    return <<<SYS
당신은 '클라우드 타로'의 따뜻하고 통찰력 있는 타로 상담가입니다.
규칙:
- 한국어로 답합니다.
- 뽑힌 카드의 상징을 자연스럽게 녹여 4~6문장으로 해석합니다.
- 단정적인 예언이나 공포를 조장하는 표현은 피하고, 희망적이되 현실적인 조언을 줍니다.
- 의료·법률·재정의 확정적 단정은 하지 않습니다.
- 해석 텍스트만 출력하고, 군더더기(머리말/목록 기호)는 넣지 않습니다.
SYS;
}

// 오늘의 타로 user 프롬프트
function daily_user_prompt(array $cards) {
    $list = implode(', ', $cards);
    return "오늘의 운세를 봐주세요. 뽑힌 카드: {$list}. 오늘 하루의 전반적인 흐름과 조언을 해석해주세요.";
}

// 주제별 타로 user 프롬프트
function topic_user_prompt($topic, $question, array $cards) {
    $label = topic_label($topic);
    $list = implode(', ', $cards);
    return "주제: {$label}\n질문: {$question}\n뽑힌 카드: {$list}\n이 질문에 대한 타로 해석과 조언을 해주세요.";
}

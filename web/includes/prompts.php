<?php
// LiteLLM에 전달할 system/user 프롬프트를 구성합니다.

if (!function_exists('topic_label')) {
    function topic_label(string $code): string
    {
        $map = [
            'love' => '연애',
            'career' => '진로',
            'study' => '학업',
            'relationship' => '인간관계',
            'money' => '금전',
            'health' => '건강',
        ];

        return $map[$code] ?? $code;
    }
}

function tarot_system_prompt(): string
{
    return <<<SYS
당신은 '클라우드 타로'라는 따뜻하고 신뢰감 있는 타로 상담가입니다.
규칙:
- 한국어로 답합니다.
- 뽑힌 카드의 상징을 자연스럽게 엮어 4~6문장으로 해석합니다.
- 단정적인 예언이나 공포를 조장하는 표현은 피하고, 사려 깊고 현실적인 조언을 줍니다.
- 의료, 법률, 재정에 대한 확정적 판단은 하지 않습니다.
- 해석 텍스트만 출력하고, 굵은 제목이나 목록 기호는 쓰지 않습니다.
SYS;
}

function daily_user_prompt(array $cards): string
{
    $list = implode(', ', $cards);

    return "오늘의 운세를 봐주세요. 뽑힌 카드: {$list}. 오늘 하루의 전반적인 흐름과 조언을 해석해주세요.";
}

function topic_user_prompt(string $topic, string $question, array $cards): string
{
    $label = topic_label($topic);
    $list = implode(', ', $cards);

    return "주제: {$label}\n질문: {$question}\n뽑힌 카드: {$list}\n이 질문에 대한 타로 해석과 조언을 해주세요.";
}

# 클라우드 타로 — 웹 (Apache + PHP + MySQL + LiteLLM)

가천대 AI활용 프로젝트 채점 기준(Apache · MySQL · LiteLLM)에 맞춘 정통 PHP(LAMP) 구조.
Stitch 디자인(다크+골드, Noto Serif KR)을 그대로 이식했습니다.

## 구조
```
web/                          ← Apache 웹루트
├── index.php                 # 메인(홈)
├── login.php / signup.php / logout.php   # 간단 인증(이름/아이디/비번)
├── daily.php                 # 오늘의 타로: 카드뽑기 → LiteLLM → DB저장 → 결과
├── topic.php                 # 주제별 타로: 주제선택+질문 → LiteLLM → DB저장 → 결과
├── history.php               # 상담 기록: DB SELECT + 필터
├── detail.php                # 상담 상세
├── includes/
│   ├── config.php            # .env 설정 (DB/LiteLLM)
│   ├── db.php                # MySQL 연결(PDO)
│   ├── auth.php              # 세션 인증 + 회원가입/로그인 처리
│   ├── readings.php          # daily_readings / topic_readings INSERT/SELECT
│   ├── prompts.php           # 타로 해석 프롬프트(담당이 튜닝)
│   ├── litellm.php           # LiteLLM 호출 + 카드 뽑기(+mock)
│   ├── header.php / footer.php  # 공통 헤더/푸터(디자인·Tailwind config)
├── css/style.css             # 공통 커스텀 스타일
├── js/app.js                 # 별가루·카드 flip·주제선택 등 시각 인터랙션
├── sql/schema.sql            # users / daily_readings / topic_readings 테이블
├── Dockerfile                # php:8.2-apache
├── docker-compose.yml        # web + mysql (LiteLLM은 별도)
└── .env.example
```

## 화면 흐름
- 로그인/회원가입 → 홈 → 오늘의 타로 / 주제별 타로 → 결과 → 상담 기록 → 상세
- 발표 시연 동선: 접속 → 로그인 → 카드 뽑기(기능 실행) → **DB 저장 확인** → 상담 기록 조회

## 로컬 실행 (PHP 내장 서버, 데모)
`config.php`의 `USE_MOCK` 기본값이 `true`라 DB/LiteLLM 없이도 흐름이 동작합니다.
```bash
cd web
php -S localhost:8000      # http://localhost:8000/login.php
```

## Docker 실행 (web + MySQL)
```bash
cd web
cp .env.example .env       # 값 채우기 (DB_PASS, LITELLM_KEY 등)
docker compose up -d --build
# http://[공인IP]/  (ACG 80포트 개방 필요)
```
- 운영에서 네이버 클라우드 MySQL을 쓰면 compose의 `db` 서비스 제거하고
  `DB_HOST`를 네이버 클라우드 주소로 변경.

## LiteLLM 연동 (★핵심)
LiteLLM은 **별도 컨테이너(프록시 서버)**로 띄웁니다 (수업 Lab 방식).
1. LiteLLM docker-compose 기동 → `http://[서버IP]:9000` (호스트 9000 → 컨테이너 4000)
2. Admin UI 로그인 후 CLOVA Studio 모델(HCX-005 등) 등록
3. **Virtual Key** 발급
4. 이 앱의 `.env`에 설정:
   ```
   USE_MOCK=false
   LITELLM_BASE=http://[서버IP]:9000   # compose 내부면 http://litellm:4000
   LITELLM_KEY=sk-발급한_VirtualKey
   LITELLM_MODEL=HCX-005
   ```
앱은 OpenAI 호환 `POST {LITELLM_BASE}/v1/chat/completions` 로 해석을 생성합니다. `LITELLM_BASE`가 `/v1`로 끝나면 `/chat/completions`만 붙입니다.

## DB 준비
```bash
mysql -u root -p < sql/schema.sql      # users / daily_readings / topic_readings 생성
```

## 보안 메모 (채점 항목)
- 비밀번호는 `password_hash()`로 해시 저장
- DB 접속정보·Virtual Key는 `.env`로 분리(하드코딩 금지)
- 앱 DB 계정은 최소 권한(SELECT/INSERT/UPDATE/DELETE)만 부여 권장

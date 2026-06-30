# 클라우드 타로 — 프론트엔드

Stitch로 생성한 6개 화면을 하나의 정적 SPA(`index.html`)로 통합한 결과물입니다.
다크+골드 / Noto Serif KR 디자인 톤을 전 화면에 통일 적용했습니다.

## 구조
```
front/
├── index.html        # 모든 화면(뷰)을 담은 단일 페이지 + 디자인 토큰
├── js/
│   ├── config.js     # API 주소, USE_MOCK 토글
│   ├── api.js        # API 호출 레이어 (+ 백엔드 없을 때 mock 폴백)
│   └── app.js        # 해시 라우터 / 인증 / 화면별 동작
├── Dockerfile        # httpd(Apache) 정적 서빙
├── apache.conf       # 정적 서빙 + /api → 백엔드 리버스 프록시
└── README.md
```

## 화면 (해시 라우팅)
| 경로 | 화면 | 비고 |
|---|---|---|
| `#/login` | 로그인 | id/pw |
| `#/signup` | 회원가입 | 이름/id/pw |
| `#/home` | 메인 | 오늘의 타로 · 주제별 타로 진입 |
| `#/daily` | 오늘의 타로 | 카드 뽑기 → 로딩 → 해석 결과 (**신규 결과 단계 추가**) |
| `#/topic` | 주제별 타로 | 주제 선택 + 질문 입력 → 결과 (**신규 제작**) |
| `#/history` | 상담 기록 | 목록/필터 + 상세 모달 |

## 로컬 실행 (백엔드 없이 데모)
`config.js`의 `USE_MOCK: true` 상태면 백엔드 없이도 전체 흐름이 동작합니다.
정적 서버로 열기만 하면 됩니다.
```bash
cd front
python -m http.server 8080
# http://localhost:8080 접속
```

## 백엔드 연동
1. `js/config.js` 에서 `USE_MOCK: false` 로 변경.
2. 같은 파일의 `API_BASE` 확인 (기본 `/api`, nginx 프록시 사용).
3. 백엔드가 아래 API를 제공하면 됩니다 (작업지시서 4장 기준):
   - `POST /api/auth/signup` `{username, password, name}` → `{token, name}`
   - `POST /api/auth/login` `{username, password}` → `{token, name}`
   - `POST /api/tarot/daily` → `{id, cards, result}`
   - `POST /api/tarot/topic` `{topic, question}` → `{id, cards, result}`
   - `GET /api/readings` → `[{id, type, topic, question, cards, result, created_at}...]`
   - `GET /api/readings/{id}` → 단건
   - 인증 토큰은 `Authorization: Bearer <token>` 헤더로 전송됨.

## Docker (Apache)
```bash
docker build -t cloud-taro-front .
docker run -d --name taro-front -p 8080:80 cloud-taro-front
```
> `apache.conf`는 `/api`를 docker-compose 서비스명 `back:8000`으로 리버스 프록시합니다.
> 백엔드 서비스명/포트가 다르면 `apache.conf`의 `ProxyPass`/`ProxyPassReverse`만 수정하세요.
> (Dockerfile에서 `mod_proxy`, `mod_proxy_http` 모듈을 자동 활성화합니다.)

# 클라우드 타로 — Claude Code 작업 지시서

> 클라우드 수업 팀 프로젝트 / 6명 / 2일 작업 → 목요일 발표
> LiteLLM 활용 / 네이버 클라우드 인스턴스 배포 / MySQL 사용

---

## 0. 이 문서의 목적
Claude Code가 이 문서만 읽고 구현을 진행할 수 있도록 정해진 사항을 정리한다.
**[확정]** = 결정됨, **[가정]** = Claude가 제안한 기본값(변경 가능), **[미정]** = 팀 확인 필요.

---

## 1. 프로젝트 개요

**[확정]** AI 타로 상담 서비스 "클라우드 타로"
- 사용자가 오늘의 타로 또는 주제별(연애·학업·취업 등) 타로를 요청
- LiteLLM으로 LLM을 호출해 타로 해석 결과를 생성
- 결과를 MySQL에 저장하고, "상담 기록"에서 다시 조회

**핵심 흐름**
```
사용자 입력(주제/질문) → 백엔드 → LiteLLM 호출(타로 해석 생성)
→ MySQL 저장 → 결과 표시 → 상담 기록 조회
```

---

## 2. 기술 스택

| 영역 | 기술 | 비고 |
|---|---|---|
| 프론트 | HTML/CSS/JS (Stitch 생성, Tailwind CDN) | **[확정]** 정적, 빌드 불필요 |
| 백엔드 | **[가정]** FastAPI (Python) | LiteLLM이 Python이라 자연스러움 |
| LLM 호출 | **[확정]** LiteLLM | API 키로 Claude/GPT 등 호출 |
| DB | **[확정]** MySQL (네이버 클라우드) | |
| 배포 | **[확정]** 네이버 클라우드 인스턴스 + Docker | 프론트/백 컨테이너 |
| 웹서버 | **[가정]** nginx (프론트 정적 서빙) | |

---

## 3. 화면 구성 (Stitch 디자인 기준)

현재 확보된 화면: **메인(홈)** — 오늘의 타로 / 주제별 타로 진입, 하단 소개 카드 3개.
네비게이션: 오늘의 타로 · 주제별 타로 · 상담 기록

**[미정/추가 필요]** 다음 화면들이 더 필요:
1. **오늘의 타로 결과** — 카드 뽑기 + LLM 해석 표시
2. **주제별 타로** — 주제 선택(LOVE/CAREER/HEALTH 등) + 질문 입력 + 결과
3. **상담 기록** — 과거 상담 목록 + 상세 조회

> 메인 화면 디자인 톤(다크 + 골드, Noto Serif KR)을 다른 화면에도 유지할 것.

---

## 4. 백엔드 API 설계 [가정 — 팀 확인 후 확정]

| 메서드 | 경로 | 기능 |
|---|---|---|
| POST | `/api/tarot/daily` | 오늘의 타로: 카드 뽑기 + LLM 해석 생성·저장 |
| POST | `/api/tarot/topic` | 주제별 타로: {topic, question} → 해석 생성·저장 |
| GET | `/api/readings` | 상담 기록 목록 조회 |
| GET | `/api/readings/{id}` | 상담 기록 상세 |

**LiteLLM 호출 규칙**
- 타로 해석용 프롬프트는 별도 파일/상수로 분리 (프롬프트 담당이 튜닝)
- 입력: 주제, 질문, 뽑힌 카드(이름) / 출력: 해석 텍스트
- 응답이 JSON이 필요하면 "JSON만 출력" 명시

---

## 5. MySQL 스키마 [가정]

```sql
CREATE TABLE readings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    type        VARCHAR(20)  NOT NULL,   -- 'daily' | 'topic'
    topic       VARCHAR(30),             -- 주제별일 때 (love/career/health 등)
    question    TEXT,                    -- 사용자 질문 (선택)
    cards       VARCHAR(255),            -- 뽑힌 카드명 (예: "The Star, The Moon")
    result      TEXT         NOT NULL,   -- LLM 생성 해석
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP
);
```

> 사용자 인증은 **[가정] 범위 외** (2일 과제라 단순화). 필요 시 user 컬럼 추가.

---

## 6. 컨테이너 구성

**[확정]** 프론트 컨테이너 (이미 준비됨)
```
cloud-taro-front/
├── Dockerfile        (nginx:alpine, index.html 서빙)
├── index.html
```
빌드/실행:
```bash
docker build -t cloud-taro-front .
docker run -d --name taro-front -p 8080:80 cloud-taro-front
```

**[가정/작업필요]** 백엔드 컨테이너 + docker-compose로 묶기
```
project/
├── front/   (nginx + index.html)
├── back/    (FastAPI + LiteLLM)
│   ├── Dockerfile
│   ├── main.py
│   ├── requirements.txt
│   └── prompts.py
└── docker-compose.yml   (front + back, MySQL은 네이버클라우드 외부 사용)
```

**프론트-백 연결**
- index.html의 "확인하기" 등 버튼에 `fetch('/api/...')` 호출 JS 추가
- CORS: 백엔드(FastAPI)에 CORS 미들웨어 허용 설정
- 배포 시 nginx에서 `/api`를 백엔드로 프록시하거나, 프론트 JS가 백엔드 공인주소 직접 호출

---

## 7. Claude Code 작업 순서 (권장)

```
1. 백엔드 골격: FastAPI + /api/tarot/daily 1개부터 동작
   → LiteLLM 호출해서 더미 카드로 해석 텍스트 반환
2. MySQL 연결 + readings 저장/조회 (GET /api/readings)
3. 프론트 연결: index.html "확인하기" → fetch → 결과 표시
4. 주제별 타로(/api/tarot/topic) + 주제 선택 UI
5. 상담 기록 화면 (목록 + 상세)
6. docker-compose로 front+back 묶기
7. 네이버 클라우드 배포 + ACG 포트 개방(80, 백엔드 포트)
```

> 우선순위: **1→2→3이 끝나면 "버튼 누르면 타로 결과 나와서 저장됨" = 데모 가능.**
> 4~5는 시간 여유 시. 6~7은 배포 단계.

---

## 8. 코딩 컨벤션 [가정 — 호민 평소 방식 반영]
- 주석은 한국어, 함수·변수명은 영어
- 백엔드: FastAPI 표준 구조, 라우터/DB/프롬프트 파일 분리
- 환경변수(.env): LiteLLM API 키, MySQL 접속정보 → 코드에 하드코딩 금지
- 프론트 기존 디자인(다크+골드) 유지, Stitch 톤 깨지 않게

---

## 9. 팀 역할 분담 [참고]
| 역할 | 담당 작업 |
|---|---|
| 백엔드 2 | FastAPI + LiteLLM 연동 / MySQL CRUD |
| 프론트 2 | 추가 화면(결과·기록) + API 연결 JS |
| 프롬프트 1 | 타로 해석 프롬프트 설계·튜닝 (prompts.py) |
| 인프라·발표 1 | 네이버클라우드 배포, ACG, 발표자료·데모 |

---

## 10. 확인 필요 사항 (팀 결정 → 이 문서 업데이트)
- [ ] 백엔드 프레임워크 FastAPI로 확정? (대안: Express/Spring)
- [ ] LiteLLM이 호출할 LLM 모델 (Claude? GPT? 크레딧 상황)
- [ ] 타로 카드 데이터 — 실제 78장 메이저/마이너 쓸지, 간소화할지
- [ ] 사용자 로그인 필요 여부 (현재 가정: 불필요)
- [ ] 배포 시 프론트-백 연결 방식 (nginx 프록시 vs 직접 호출)

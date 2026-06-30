// ===== API 레이어 =====
// 작업지시서 4장 API 설계 기준.
//   POST /api/auth/signup   {username, password, name}
//   POST /api/auth/login    {username, password}        -> {token, name}
//   POST /api/tarot/daily                                -> {id, cards, result}
//   POST /api/tarot/topic   {topic, question}            -> {id, cards, result}
//   GET  /api/readings                                   -> [reading...]
//   GET  /api/readings/{id}                              -> reading
//
// USE_MOCK=true 이면 백엔드 없이 localStorage 기반 더미로 동작(데모용).
// 백엔드 연동 담당자는 config.js의 USE_MOCK 을 false 로 바꾸면 됨.

const API = (() => {
  const base = () => window.CONFIG.API_BASE;
  const token = () => localStorage.getItem("ct_token");

  async function http(method, path, body) {
    const res = await fetch(base() + path, {
      method,
      headers: {
        "Content-Type": "application/json",
        ...(token() ? { Authorization: "Bearer " + token() } : {}),
      },
      ...(body ? { body: JSON.stringify(body) } : {}),
    });
    if (!res.ok) {
      let msg = "요청에 실패했습니다.";
      try { msg = (await res.json()).detail || msg; } catch (_) {}
      throw new Error(msg);
    }
    return res.status === 204 ? null : res.json();
  }

  // ---------- 타로 카드 풀 (목 + UI 표시용) ----------
  const CARD_POOL = [
    "The Star", "The Moon", "The Sun", "The World", "The Magician",
    "The High Priestess", "The Empress", "The Emperor", "The Lovers",
    "The Chariot", "Strength", "The Hermit", "Wheel of Fortune", "Justice",
    "Temperance", "The Tower", "The Hanged Man", "Judgement", "The Fool",
  ];
  const CARD_KO = {
    "The Star": "별", "The Moon": "달", "The Sun": "태양", "The World": "세계",
    "The Magician": "마법사", "The High Priestess": "여사제", "The Empress": "여황제",
    "The Emperor": "황제", "The Lovers": "연인", "The Chariot": "전차", "Strength": "힘",
    "The Hermit": "은둔자", "Wheel of Fortune": "운명의 수레바퀴", "Justice": "정의",
    "Temperance": "절제", "The Tower": "탑", "The Hanged Man": "매달린 사람",
    "Judgement": "심판", "The Fool": "광대",
  };
  function pick3() {
    const p = [...CARD_POOL];
    const out = [];
    for (let i = 0; i < 3; i++) out.push(p.splice(Math.floor(Math.random() * p.length), 1)[0]);
    return out;
  }

  // ---------- MOCK 구현 ----------
  const mock = {
    _readings() { return JSON.parse(localStorage.getItem("ct_mock_readings") || "[]"); },
    _save(list) { localStorage.setItem("ct_mock_readings", JSON.stringify(list)); },
    _add(rec) {
      const list = mock._readings();
      rec.id = (list.at(-1)?.id || 0) + 1;
      rec.created_at = new Date().toISOString();
      list.push(rec);
      mock._save(list);
      return rec;
    },
    async signup({ name }) { return { token: "mock-" + Date.now(), name }; },
    async login({ username }) { return { token: "mock-" + Date.now(), name: username }; },
    async daily() {
      const cards = pick3();
      const names = cards.map((c) => CARD_KO[c] || c).join(", ");
      return mock._add({
        type: "daily", topic: null, question: null,
        cards: cards.join(", "),
        result: `오늘은 ${names} 카드가 당신을 찾아왔습니다. 긍정적인 에너지가 가득한 하루로, 당신의 직관이 빛을 발하는 시기입니다. 작은 변화에 마음을 열고 차분히 흐름을 따라가 보세요. 우주가 당신의 편에 서 있습니다.`,
      });
    },
    async topic({ topic, question }) {
      const cards = pick3();
      const names = cards.map((c) => CARD_KO[c] || c).join(", ");
      return mock._add({
        type: "topic", topic, question,
        cards: cards.join(", "),
        result: `'${question}'에 대한 답으로 ${names} 카드가 나타났습니다. 지금은 신중함과 용기가 함께 필요한 시기입니다. 마음 속 진실한 목소리에 귀 기울인다면, 머지않아 원하는 방향으로 길이 열릴 것입니다.`,
      });
    },
    async readings() { return mock._readings().slice().reverse(); },
    async reading(id) { return mock._readings().find((r) => r.id == id); },
  };

  // ---------- 실제/목 분기 ----------
  const real = {
    signup: (d) => http("POST", "/auth/signup", d),
    login: (d) => http("POST", "/auth/login", d),
    daily: () => http("POST", "/tarot/daily"),
    topic: (d) => http("POST", "/tarot/topic", d),
    readings: () => http("GET", "/readings"),
    reading: (id) => http("GET", "/readings/" + id),
  };

  const impl = (fn, ...args) => (window.CONFIG.USE_MOCK ? mock[fn](...args) : real[fn](...args));

  return {
    CARD_KO,
    signup: (d) => impl("signup", d),
    login: (d) => impl("login", d),
    daily: () => impl("daily"),
    topic: (d) => impl("topic", d),
    readings: () => impl("readings"),
    reading: (id) => impl("reading", id),
  };
})();

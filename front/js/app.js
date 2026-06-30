// ===== 앱 로직: 라우터 / 인증 / 화면별 동작 =====
(() => {
  "use strict";

  // ---------- 인증 상태 ----------
  const auth = {
    get name() { return localStorage.getItem("ct_name"); },
    get token() { return localStorage.getItem("ct_token"); },
    set(token, name) { localStorage.setItem("ct_token", token); localStorage.setItem("ct_name", name); },
    clear() { localStorage.removeItem("ct_token"); localStorage.removeItem("ct_name"); },
    get isIn() { return !!this.token; },
  };

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // ---------- 라우터 ----------
  const PUBLIC = ["/login", "/signup"];
  function currentPath() { return (location.hash.replace(/^#/, "") || "/home"); }

  function render() {
    let path = currentPath();
    // 로그인 안 했으면 보호 화면 접근 시 로그인으로
    if (!auth.isIn && !PUBLIC.includes(path)) { location.hash = "#/login"; return; }
    // 로그인 했는데 로그인/회원가입 가면 홈으로
    if (auth.isIn && PUBLIC.includes(path)) { location.hash = "#/home"; return; }

    const view = path.replace("/", "") || "home";
    $$("[data-view]").forEach((el) => el.classList.toggle("active", el.dataset.view === view));
    $("#site-header").style.display = PUBLIC.includes(path) ? "none" : "";

    // 네비 활성화 표시
    $$(".nav-link").forEach((a) => {
      const on = a.dataset.nav === path;
      a.classList.toggle("text-primary", on);
      a.classList.toggle("border-b-2", on);
      a.classList.toggle("border-primary", on);
      a.classList.toggle("text-on-surface-variant", !on);
    });

    syncAuthUI();
    window.scrollTo(0, 0);

    if (view === "history") loadHistory();
    if (view === "daily") resetDaily();
    if (view === "topic") resetTopic();
    if (view === "home") $("#home-username").textContent = auth.name || "여행자";
  }

  function syncAuthUI() {
    $("#auth-btn-label").textContent = auth.isIn ? "로그아웃" : "로그인";
    $("#auth-btn .material-symbols-outlined").textContent = auth.isIn ? "logout" : "login";
    $("#user-greeting").textContent = auth.isIn ? `${auth.name}님` : "";
  }

  $("#auth-btn").addEventListener("click", () => {
    if (auth.isIn) { auth.clear(); location.hash = "#/login"; }
    else location.hash = "#/login";
  });

  window.addEventListener("hashchange", render);

  // ---------- 폼 헬퍼 ----------
  function showErr(form, msg) {
    const el = $("[data-error]", form);
    if (!el) return;
    el.textContent = msg; el.classList.toggle("hidden", !msg);
  }

  // ---------- 로그인 ----------
  $("#login-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    showErr(e.target, "");
    const fd = new FormData(e.target);
    try {
      const r = await API.login({ username: fd.get("username"), password: fd.get("password") });
      auth.set(r.token, r.name);
      location.hash = "#/home";
    } catch (err) { showErr(e.target, err.message); }
  });

  // ---------- 회원가입 ----------
  $("#signup-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    showErr(e.target, "");
    const fd = new FormData(e.target);
    try {
      const r = await API.signup({
        name: fd.get("name"), username: fd.get("username"), password: fd.get("password"),
      });
      auth.set(r.token, r.name);
      location.hash = "#/home";
    } catch (err) { showErr(e.target, err.message); }
  });

  // ---------- 카드 UI 빌더 ----------
  function cardEl(name) {
    const ko = API.CARD_KO[name] || name;
    const d = document.createElement("div");
    d.className = "tarot-card w-28 h-44 flipped";
    d.innerHTML = `
      <div class="tarot-inner">
        <div class="tarot-face bg-surface-container border border-primary/40 flex items-center justify-center">
          <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span>
        </div>
        <div class="tarot-face tarot-back bg-gradient-to-b from-surface-container-high to-surface-container border border-primary/60 flex flex-col items-center justify-center gap-2 p-2"
             style="box-shadow:0 0 20px rgba(212,175,55,0.4)">
          <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">star</span>
          <span class="text-primary font-headline text-center text-sm">${ko}</span>
          <span class="text-on-surface-variant text-[10px] uppercase tracking-wider text-center">${name}</span>
        </div>
      </div>`;
    return d;
  }
  function renderCards(container, cardsStr) {
    container.innerHTML = "";
    cardsStr.split(",").map((c) => c.trim()).filter(Boolean).forEach((n) => container.appendChild(cardEl(n)));
  }

  // ---------- 오늘의 타로 ----------
  function resetDaily() {
    $("#daily-intro").classList.remove("hidden"); $("#daily-intro").style.display = "";
    $("#daily-loading").classList.add("hidden"); $("#daily-loading").style.display = "none";
    $("#daily-result").classList.add("hidden");
  }
  $("#daily-draw-btn").addEventListener("click", drawDaily);
  $("#daily-again").addEventListener("click", drawDaily);
  async function drawDaily() {
    $("#daily-intro").style.display = "none";
    $("#daily-result").classList.add("hidden");
    const load = $("#daily-loading"); load.classList.remove("hidden"); load.style.display = "flex";
    try {
      const r = await API.daily();
      renderCards($("#daily-cards"), r.cards);
      $("#daily-interpretation").textContent = r.result;
      load.style.display = "none";
      $("#daily-result").classList.remove("hidden");
    } catch (err) {
      load.style.display = "none"; resetDaily();
      alert("타로 해석을 불러오지 못했습니다: " + err.message);
    }
  }

  // ---------- 주제별 타로 ----------
  const TOPIC_LABEL = { love: "연애운", career: "취업·진로", study: "학업운", money: "금전운", health: "건강운", relationship: "인간관계" };
  let selectedTopic = null;
  function resetTopic() {
    selectedTopic = null;
    $("#topic-form-wrap").style.display = "";
    $("#topic-loading").classList.add("hidden"); $("#topic-loading").style.display = "none";
    $("#topic-result").classList.add("hidden");
    $("#topic-question").value = "";
    $$(".topic-chip").forEach((b) => b.classList.remove("!border-primary", "!bg-primary/10"));
    const btn = $("#topic-draw-btn");
    btn.disabled = true; btn.textContent = "주제를 먼저 선택하세요";
  }
  $$(".topic-chip").forEach((b) => b.addEventListener("click", () => {
    selectedTopic = b.dataset.topic;
    $$(".topic-chip").forEach((x) => x.classList.remove("!border-primary", "!bg-primary/10"));
    b.classList.add("!border-primary", "!bg-primary/10");
    const btn = $("#topic-draw-btn"); btn.disabled = false; btn.textContent = "카드 뽑기";
  }));
  $("#topic-draw-btn").addEventListener("click", drawTopic);
  $("#topic-again").addEventListener("click", resetTopic);
  async function drawTopic() {
    const question = $("#topic-question").value.trim();
    if (!selectedTopic) return;
    if (!question) { showErr($("#topic-form-wrap"), "질문을 입력해주세요."); return; }
    showErr($("#topic-form-wrap"), "");
    $("#topic-form-wrap").style.display = "none";
    const load = $("#topic-loading"); load.classList.remove("hidden"); load.style.display = "flex";
    try {
      const r = await API.topic({ topic: selectedTopic, question });
      renderCards($("#topic-cards"), r.cards);
      $("#topic-result-label").textContent = (TOPIC_LABEL[selectedTopic] || "주제") + " 해석";
      $("#topic-result-question").textContent = "Q. " + question;
      $("#topic-interpretation").textContent = r.result;
      load.style.display = "none";
      $("#topic-result").classList.remove("hidden");
    } catch (err) {
      load.style.display = "none"; $("#topic-form-wrap").style.display = "";
      alert("타로 해석을 불러오지 못했습니다: " + err.message);
    }
  }

  // ---------- 상담 기록 ----------
  let allReadings = [];
  let historyFilter = "all";
  async function loadHistory() {
    try {
      allReadings = await API.readings();
    } catch (err) { allReadings = []; }
    renderHistory();
  }
  $$("#history-filter button").forEach((b) => b.addEventListener("click", () => {
    historyFilter = b.dataset.filter;
    $$("#history-filter button").forEach((x) => {
      const on = x === b;
      x.classList.toggle("bg-primary-container", on);
      x.classList.toggle("text-on-primary-container", on);
      x.classList.toggle("shadow-lg", on);
      x.classList.toggle("text-on-surface-variant", !on);
    });
    renderHistory();
  }));

  function fmtDate(iso) {
    const d = new Date(iso);
    const p = (n) => String(n).padStart(2, "0");
    return `${d.getFullYear()}.${p(d.getMonth() + 1)}.${p(d.getDate())} ${p(d.getHours())}:${p(d.getMinutes())}`;
  }
  function badge(r) {
    if (r.type === "daily")
      return `<span class="px-2 py-0.5 bg-primary/10 text-primary border border-primary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Today's Reading</span>`;
    return `<span class="px-2 py-0.5 bg-tertiary-container/20 text-tertiary border border-tertiary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Topic: ${(TOPIC_LABEL[r.topic] || r.topic || "")}</span>`;
  }
  function miniCards(cardsStr) {
    return cardsStr.split(",").map((c) => c.trim()).filter(Boolean).map((n) => {
      const ko = API.CARD_KO[n] || n;
      return `<div class="w-14 h-20 rounded-lg bg-surface-container border border-primary/30 flex flex-col items-center justify-center gap-1">
        <span class="material-symbols-outlined text-primary/70 text-base">auto_awesome</span>
        <span class="text-[9px] text-on-surface-variant text-center px-1">${ko}</span></div>`;
    }).join("");
  }

  function renderHistory() {
    const grid = $("#history-grid");
    const list = allReadings.filter((r) => historyFilter === "all" || r.type === historyFilter);
    $("#history-empty").classList.toggle("hidden", list.length > 0);
    $("#history-empty").style.display = list.length > 0 ? "none" : "flex";
    grid.style.display = list.length > 0 ? "" : "none";
    grid.innerHTML = list.map((r) => {
      const accent = r.type === "daily" ? "border-primary" : "border-tertiary";
      const title = r.type === "daily" ? "오늘의 운세" : (r.question || "주제별 상담");
      const snippet = (r.result || "").slice(0, 90) + ((r.result || "").length > 90 ? "…" : "");
      return `<div class="glass-card p-stack-md flex flex-col gap-4 rounded-xl">
        <div class="flex justify-between items-start">
          <div>
            <div class="flex items-center gap-2 mb-1">${badge(r)}
              <span class="text-on-surface-variant font-label-sm text-label-sm">${fmtDate(r.created_at)}</span></div>
            <h3 class="font-headline text-headline-md text-on-surface">${title}</h3>
          </div>
        </div>
        <div class="flex gap-2 my-1">${miniCards(r.cards || "")}</div>
        <div class="bg-surface-container-high/50 p-4 rounded-2xl border-l-4 ${accent}">
          <p class="text-body-md text-on-surface-variant italic">"${snippet}"</p>
        </div>
        <div class="flex justify-end">
          <button data-detail="${r.id}" class="flex items-center gap-1 text-primary hover:underline font-label-sm text-label-sm">
            상세 보기 <span class="material-symbols-outlined text-sm">arrow_forward</span></button>
        </div>
      </div>`;
    }).join("");
    $$("[data-detail]", grid).forEach((b) => b.addEventListener("click", () => openDetail(b.dataset.detail)));
  }

  // ---------- 상세 모달 ----------
  async function openDetail(id) {
    let r;
    try { r = await API.reading(id); } catch (_) { r = allReadings.find((x) => x.id == id); }
    if (!r) return;
    const accent = r.type === "daily" ? "border-primary" : "border-tertiary";
    const title = r.type === "daily" ? "오늘의 운세" : (r.question || "주제별 상담");
    $("#detail-body").innerHTML = `
      <div class="flex items-center gap-2 mb-2">${badge(r)}
        <span class="text-on-surface-variant font-label-sm text-label-sm">${fmtDate(r.created_at)}</span></div>
      <h2 class="font-headline text-headline-lg text-on-surface mb-stack-md">${title}</h2>
      <div class="flex gap-3 justify-center mb-stack-md flex-wrap">${miniCards(r.cards || "").replace(/w-14 h-20/g, "w-20 h-28")}</div>
      <div class="bg-surface-container-high/50 p-5 rounded-2xl border-l-4 ${accent}">
        <p class="text-body-lg text-on-surface leading-relaxed whitespace-pre-line">${r.result || ""}</p>
      </div>`;
    const m = $("#detail-modal"); m.classList.remove("hidden"); m.style.display = "flex";
  }
  function closeDetail() { const m = $("#detail-modal"); m.classList.add("hidden"); m.style.display = "none"; }
  $("#detail-close").addEventListener("click", closeDetail);
  $("#detail-modal").addEventListener("click", (e) => { if (e.target.id === "detail-modal") closeDetail(); });

  // ---------- 별가루 배경 ----------
  function createStardust() {
    const c = $("#stardust-canvas");
    for (let i = 0; i < 150; i++) {
      const s = document.createElement("div");
      s.className = "absolute bg-white rounded-full";
      const size = Math.random() * 2;
      s.style.width = s.style.height = `${size}px`;
      s.style.left = `${Math.random() * 100}%`;
      s.style.top = `${Math.random() * 100}%`;
      s.style.boxShadow = `0 0 ${size * 2}px white`;
      s.animate([{ opacity: 0.1 }, { opacity: 0.8 }, { opacity: 0.1 }],
        { duration: 2000 + Math.random() * 3000, iterations: Infinity, delay: Math.random() * 2000 });
      c.appendChild(s);
    }
  }

  // ---------- 헤더 스크롤 효과 ----------
  window.addEventListener("scroll", () => {
    const h = $("#site-header");
    if (window.scrollY > 20) { h.classList.add("bg-surface/80", "py-2"); h.classList.remove("py-4"); }
    else { h.classList.remove("bg-surface/80", "py-2"); h.classList.add("py-4"); }
  });

  // ---------- 시작 ----------
  window.addEventListener("load", () => { createStardust(); render(); });
})();

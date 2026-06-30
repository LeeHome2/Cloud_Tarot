// ===== 시각 인터랙션 (서버 렌더 후 동작) =====

// 배경 별가루
(function stardust() {
  var c = document.getElementById('stardust-canvas');
  if (!c) return;
  for (var i = 0; i < 150; i++) {
    var s = document.createElement('div');
    s.className = 'absolute bg-white rounded-full';
    var size = Math.random() * 2;
    s.style.width = s.style.height = size + 'px';
    s.style.left = Math.random() * 100 + '%';
    s.style.top = Math.random() * 100 + '%';
    s.style.boxShadow = '0 0 ' + (size * 2) + 'px white';
    s.animate([{ opacity: 0.1 }, { opacity: 0.8 }, { opacity: 0.1 }],
      { duration: 2000 + Math.random() * 3000, iterations: Infinity, delay: Math.random() * 2000 });
    c.appendChild(s);
  }
})();

// 헤더 스크롤 효과
window.addEventListener('scroll', function () {
  var h = document.getElementById('site-header');
  if (!h) return;
  if (window.scrollY > 20) { h.classList.add('bg-surface/80', 'py-2'); h.classList.remove('py-4'); }
  else { h.classList.remove('bg-surface/80', 'py-2'); h.classList.add('py-4'); }
});

// 결과 카드 flip 인 (페이지에 .tarot-card.preflip 있으면 잠깐 뒤 뒤집음)
window.addEventListener('load', function () {
  var cards = document.querySelectorAll('.tarot-card.preflip');
  cards.forEach(function (card, idx) {
    setTimeout(function () { card.classList.add('flipped'); }, 250 + idx * 250);
  });
});

// 주제별 타로: 주제 칩 선택 → hidden input 채우고 버튼 활성화
(function topicChips() {
  var chips = document.querySelectorAll('.topic-chip');
  if (!chips.length) return;
  var hidden = document.getElementById('topic-input');
  var btn = document.getElementById('topic-submit');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) { c.classList.remove('selected'); });
      chip.classList.add('selected');
      if (hidden) hidden.value = chip.dataset.topic;
      if (btn) { btn.disabled = false; btn.textContent = '카드 뽑기'; }
    });
  });
})();

// 폼 제출 시 로딩 표시(문페이즈) — submit 후 버튼 비활성화 + 로딩 영역 노출
(function submitLoading() {
  document.querySelectorAll('form[data-loading]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type=submit]');
      if (btn) { btn.disabled = true; }
      var load = document.getElementById(form.getAttribute('data-loading'));
      if (load) { load.classList.remove('hidden'); load.style.display = 'flex'; }
    });
  });
})();

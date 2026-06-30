<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/litellm.php';
require_once __DIR__ . '/includes/readings.php';

$result = null; $cards = []; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $cards = draw_cards(3);
        $messages = [
            ['role' => 'system', 'content' => tarot_system_prompt()],
            ['role' => 'user',   'content' => daily_user_prompt($cards)],
        ];
        $result = litellm_chat($messages);                       // LiteLLM 호출
        save_reading('daily', null, null, implode(', ', $cards), $result); // MySQL 저장
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
$page_title = '클라우드 타로 - 오늘의 타로';
$active = 'daily';
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-container-max mx-auto px-gutter py-stack-lg min-h-screen">
  <header class="text-center mb-stack-lg">
    <h1 class="font-headline text-headline-xl gold-gradient-text mb-3">오늘의 타로</h1>
    <p class="text-body-lg text-on-surface-variant max-w-2xl mx-auto">
      오늘 하루의 흐름을 카드 3장으로 확인해보세요.<br class="hidden md:block"/>
      우주의 기운이 당신에게 전하는 메시지를 읽어드립니다.
    </p>
  </header>

  <?php if ($error): ?>
    <div class="glass-card rounded-xl p-stack-md max-w-2xl mx-auto border-l-4 border-error mb-stack-md">
      <p class="text-error"><?= htmlspecialchars($error) ?></p>
    </div>
  <?php endif; ?>

  <?php if ($result === null): ?>
    <!-- 카드 뽑기 전 -->
    <div class="flex flex-col items-center gap-stack-md py-stack-md">
      <div class="flex gap-4">
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/30 flex items-center justify-center -rotate-6">
          <span class="material-symbols-outlined text-primary/40 text-4xl">auto_awesome</span></div>
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/40 flex items-center justify-center scale-110 z-10">
          <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span></div>
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/30 flex items-center justify-center rotate-6">
          <span class="material-symbols-outlined text-primary/40 text-4xl">auto_awesome</span></div>
      </div>
      <form method="post" data-loading="daily-loading">
        <button type="submit" class="btn-gold px-10 py-4 rounded-full font-bold text-lg">오늘의 카드 뽑기</button>
      </form>
      <div id="daily-loading" class="hidden flex-col items-center gap-4 py-stack-md">
        <span class="material-symbols-outlined text-primary text-6xl moon-loader" style="font-variation-settings:'FILL' 1;">dark_mode</span>
        <p class="text-on-surface-variant">우주의 기운을 모으는 중입니다...</p>
      </div>
    </div>
  <?php else: ?>
    <!-- 결과 -->
    <div class="flex justify-center gap-gutter flex-wrap mb-stack-lg">
      <?php foreach ($cards as $c): ?>
        <div class="tarot-card preflip w-28 h-44">
          <div class="tarot-inner">
            <div class="tarot-face bg-surface-container border border-primary/40 flex items-center justify-center">
              <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span>
            </div>
            <div class="tarot-face tarot-back bg-gradient-to-b from-surface-container-high to-surface-container border border-primary/60 flex flex-col items-center justify-center gap-2 p-2"
                 style="box-shadow:0 0 20px rgba(212,175,55,0.4)">
              <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">star</span>
              <span class="text-primary font-headline text-center text-sm"><?= htmlspecialchars(card_ko($c)) ?></span>
              <span class="text-on-surface-variant text-[10px] uppercase tracking-wider text-center"><?= htmlspecialchars($c) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="glass-card rounded-xl p-stack-md max-w-3xl mx-auto border-l-4 border-primary">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary">auto_stories</span>
        <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest">오늘의 해석</span>
      </div>
      <p class="font-body text-body-lg text-on-surface leading-relaxed whitespace-pre-line"><?= htmlspecialchars($result) ?></p>
    </div>
    <div class="text-center mt-stack-md flex justify-center gap-4">
      <a href="daily.php" class="border border-primary/40 text-primary px-6 py-3 rounded-full hover:bg-primary/10 transition-colors">다시 뽑기</a>
      <a href="history.php" class="btn-gold px-6 py-3 rounded-full font-bold">상담 기록 보기</a>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

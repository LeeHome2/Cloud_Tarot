<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/litellm.php';
require_once __DIR__ . '/includes/readings.php';

$error = '';
$reading = get_today_daily();   // 오늘 이미 본 운세(있으면 그걸 보여줌)

// 오늘 아직 안 뽑았고, 뽑기 요청이 오면 1회 생성·저장
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$reading) {
    try {
        $cards = draw_cards(3);
        $messages = [
            ['role' => 'system', 'content' => tarot_system_prompt()],
            ['role' => 'user',   'content' => daily_user_prompt($cards)],
        ];
        $result = litellm_chat($messages);                                   // LiteLLM 호출
        $id = save_reading('daily', null, null, implode(', ', $cards), $result); // MySQL 저장
        $reading = get_reading($id) ?: [
            'type' => 'daily', 'cards' => implode(', ', $cards),
            'result' => $result, 'created_at' => date('Y-m-d H:i:s'),
        ];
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

  <?php if ($reading === null): ?>
    <!-- 아직 오늘 안 뽑음: 뽑기 화면 -->
    <div class="flex flex-col items-center gap-stack-md py-stack-md">
      <div class="flex gap-4">
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/30 flex items-center justify-center -rotate-6">
          <span class="material-symbols-outlined text-primary/40 text-4xl">auto_awesome</span></div>
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/40 flex items-center justify-center scale-110 z-10">
          <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span></div>
        <div class="w-24 h-36 rounded-lg bg-surface-container border border-primary/30 flex items-center justify-center rotate-6">
          <span class="material-symbols-outlined text-primary/40 text-4xl">auto_awesome</span></div>
      </div>
      <p class="text-on-surface-variant text-sm">오늘의 운세는 하루에 한 번만 확인할 수 있어요.</p>
      <form method="post" data-loading="daily-loading">
        <button type="submit" class="btn-gold px-10 py-4 rounded-full font-bold text-lg">오늘의 카드 뽑기</button>
      </form>
      <div id="daily-loading" class="hidden flex-col items-center gap-4 py-stack-md">
        <span class="material-symbols-outlined text-primary text-6xl moon-loader" style="font-variation-settings:'FILL' 1;">dark_mode</span>
        <p class="text-on-surface-variant">우주의 기운을 모으는 중입니다...</p>
      </div>
    </div>
  <?php else:
    $cards = array_filter(array_map('trim', explode(',', $reading['cards'])));
  ?>
    <!-- 오늘의 운세 (저장본) -->
    <div class="text-center mb-stack-md">
      <span class="inline-flex items-center gap-1 text-on-surface-variant text-sm">
        <span class="material-symbols-outlined text-primary text-base">check_circle</span>
        <?= date('Y년 m월 d일', strtotime($reading['created_at'])) ?>의 운세
      </span>
    </div>
    <div class="flex justify-center gap-gutter flex-wrap mb-stack-lg">
      <?php foreach ($cards as $c) echo card_html($c); ?>
    </div>
    <div class="glass-card rounded-xl p-stack-md max-w-3xl mx-auto border-l-4 border-primary">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary">auto_stories</span>
        <span class="font-label-sm text-label-sm text-primary uppercase tracking-widest">오늘의 해석</span>
      </div>
      <p class="font-body text-body-lg text-on-surface leading-relaxed whitespace-pre-line"><?= htmlspecialchars($reading['result']) ?></p>
    </div>
    <div class="text-center mt-stack-md flex justify-center gap-4">
      <a href="topic.php" class="border border-primary/40 text-primary px-6 py-3 rounded-full hover:bg-primary/10 transition-colors">주제별 타로 보기</a>
      <a href="history.php" class="btn-gold px-6 py-3 rounded-full font-bold">상담 기록 보기</a>
    </div>
    <p class="text-center text-on-surface-variant/60 text-xs mt-stack-md">다음 운세는 내일 다시 확인할 수 있어요.</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

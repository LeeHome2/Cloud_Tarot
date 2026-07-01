<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/litellm.php';
require_once __DIR__ . '/includes/readings.php';

$id = (int)($_GET['id'] ?? 0);
$type = $_GET['type'] ?? '';
$type = in_array($type, ['daily', 'topic'], true) ? $type : '';
$r  = $type === '' ? get_reading($id) : get_reading($type, $id);

$page_title = '클라우드 타로 - 상담 상세';
$active = 'history';
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-3xl mx-auto px-gutter py-stack-lg min-h-screen">
  <a href="history.php" class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary mb-stack-md text-sm">
    <span class="material-symbols-outlined text-base">arrow_back</span> 상담 기록으로</a>

  <?php if (!$r): ?>
    <div class="glass-card rounded-xl p-stack-md border-l-4 border-error">
      <p class="text-error">해당 상담 기록을 찾을 수 없습니다.</p>
    </div>
  <?php else:
    $isDaily = $r['type'] === 'daily';
    $accent  = $isDaily ? 'border-primary' : 'border-tertiary';
    $title   = $isDaily ? '오늘의 운세' : ($r['question'] ?: '주제별 상담');
  ?>
    <div class="glass-card rounded-xl p-stack-md">
      <div class="flex items-center gap-2 mb-2">
        <?php if ($isDaily): ?>
          <span class="px-2 py-0.5 bg-primary/10 text-primary border border-primary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Today's Reading</span>
        <?php else: ?>
          <span class="px-2 py-0.5 bg-tertiary-container/20 text-tertiary border border-tertiary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Topic: <?= htmlspecialchars(topic_label($r['topic'])) ?></span>
        <?php endif; ?>
        <span class="text-on-surface-variant font-label-sm text-label-sm"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></span>
      </div>
      <h2 class="font-headline text-headline-lg text-on-surface mb-stack-md"><?= htmlspecialchars($title) ?></h2>

      <div class="flex gap-3 justify-center mb-stack-md flex-wrap">
        <?php foreach (reading_cards($r) as $c): ?>
          <div class="text-center">
            <?= card_mini_html($c, 'w-24 h-36') ?>
            <div class="text-primary font-headline text-xs mt-1"><?= htmlspecialchars(card_ko($c)) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="bg-surface-container-high/50 p-5 rounded-2xl border-l-4 <?= $accent ?>">
        <p class="text-body-lg text-on-surface leading-relaxed whitespace-pre-line"><?= htmlspecialchars($r['result']) ?></p>
      </div>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

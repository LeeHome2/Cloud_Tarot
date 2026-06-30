<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/litellm.php';   // card_ko, topic_label
require_once __DIR__ . '/includes/readings.php';

$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, ['all', 'daily', 'topic'], true)) $filter = 'all';
$list = get_readings($filter);

function mini_cards_html($cardsStr) {
    $out = '';
    foreach (array_filter(array_map('trim', explode(',', $cardsStr))) as $n) {
        $ko = htmlspecialchars(card_ko($n));
        $out .= '<div class="w-14 h-20 rounded-lg bg-surface-container border border-primary/30 flex flex-col items-center justify-center gap-1">'
              . '<span class="material-symbols-outlined text-primary/70 text-base">auto_awesome</span>'
              . '<span class="text-[9px] text-on-surface-variant text-center px-1">' . $ko . '</span></div>';
    }
    return $out;
}

$page_title = '클라우드 타로 - 상담 기록';
$active = 'history';
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-container-max mx-auto px-gutter py-stack-lg min-h-screen">
  <div class="flex flex-col md:flex-row justify-between items-end mb-stack-md gap-stack-sm">
    <div>
      <h1 class="font-headline text-headline-xl gold-gradient-text mb-2">상담 기록</h1>
      <p class="text-on-surface-variant max-w-xl">당신의 운명이 머물다 간 흔적들을 살펴보세요. 과거의 조언이 현재의 길이 될 수 있습니다.</p>
    </div>
    <div class="flex bg-surface-container-low p-1.5 rounded-2xl glass-card border-primary/10">
      <?php foreach (['all'=>'전체 보기','daily'=>'오늘의 타로','topic'=>'주제별 타로'] as $key=>$label):
        $on = $filter === $key; ?>
        <a href="history.php?filter=<?= $key ?>"
           class="px-6 py-2 rounded-xl font-label-sm text-label-sm transition-all <?= $on ? 'bg-primary-container text-on-primary-container shadow-lg' : 'text-on-surface-variant hover:text-primary' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if (empty($list)): ?>
    <div class="flex flex-col items-center justify-center py-24 text-center">
      <div class="w-24 h-24 mb-6 rounded-full bg-surface-container flex items-center justify-center border border-primary/20">
        <span class="material-symbols-outlined text-primary text-5xl opacity-50">auto_awesome</span>
      </div>
      <h2 class="font-headline text-headline-md text-on-surface mb-2">아직 상담 기록이 없습니다.</h2>
      <p class="text-on-surface-variant mb-stack-md max-w-sm">새로운 타로 상담을 시작하여 당신의 운명을 확인하고 기록해보세요.</p>
      <a href="daily.php" class="btn-gold px-8 py-3 rounded-full font-bold uppercase tracking-widest">상담 시작하기</a>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-stack-md">
      <?php foreach ($list as $r):
        $isDaily = $r['type'] === 'daily';
        $accent  = $isDaily ? 'border-primary' : 'border-tertiary';
        $title   = $isDaily ? '오늘의 운세' : ($r['question'] ?: '주제별 상담');
        $snippet = mb_substr($r['result'], 0, 90) . (mb_strlen($r['result']) > 90 ? '…' : '');
      ?>
      <div class="glass-card p-stack-md flex flex-col gap-4 rounded-xl">
        <div class="flex items-center gap-2 mb-1">
          <?php if ($isDaily): ?>
            <span class="px-2 py-0.5 bg-primary/10 text-primary border border-primary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Today's Reading</span>
          <?php else: ?>
            <span class="px-2 py-0.5 bg-tertiary-container/20 text-tertiary border border-tertiary/20 rounded-full text-[10px] font-bold uppercase tracking-wider">Topic: <?= htmlspecialchars(topic_label($r['topic'])) ?></span>
          <?php endif; ?>
          <span class="text-on-surface-variant font-label-sm text-label-sm"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></span>
        </div>
        <h3 class="font-headline text-headline-md text-on-surface"><?= htmlspecialchars($title) ?></h3>
        <div class="flex gap-2 my-1"><?= mini_cards_html($r['cards']) ?></div>
        <div class="bg-surface-container-high/50 p-4 rounded-2xl border-l-4 <?= $accent ?>">
          <p class="text-body-md text-on-surface-variant italic">"<?= htmlspecialchars($snippet) ?>"</p>
        </div>
        <div class="flex justify-end">
          <a href="detail.php?id=<?= (int)$r['id'] ?>" class="flex items-center gap-1 text-primary hover:underline font-label-sm text-label-sm">
            상세 보기 <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/includes/litellm.php';
require_once __DIR__ . '/includes/readings.php';

$result = null; $cards = []; $error = '';
$topic = $_POST['topic'] ?? '';
$question = trim($_POST['question'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($topic === '' || $question === '') {
        $error = '주제를 선택하고 질문을 입력해주세요.';
    } else {
        try {
            $cards = draw_cards(3);
            $messages = [
                ['role' => 'system', 'content' => tarot_system_prompt()],
                ['role' => 'user',   'content' => topic_user_prompt($topic, $question, $cards)],
            ];
            $result = litellm_chat($messages);
            save_reading('topic', $topic, $question, implode(', ', $cards), $result);
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

$topics = [
    'love' => ['favorite','연애운'], 'career' => ['work','취업·진로'], 'study' => ['school','학업운'],
    'money' => ['payments','금전운'], 'health' => ['spa','건강운'], 'relationship' => ['groups','인간관계'],
];
$page_title = '클라우드 타로 - 주제별 타로';
$active = 'topic';
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-container-max mx-auto px-gutter py-stack-lg min-h-screen">
  <header class="text-center mb-stack-lg">
    <h1 class="font-headline text-headline-xl gold-gradient-text mb-3">주제별 타로</h1>
    <p class="text-body-lg text-on-surface-variant max-w-2xl mx-auto">
      고민의 주제를 선택하고 질문을 들려주세요.<br class="hidden md:block"/>
      구름이 당신만을 위한 맞춤 해석을 전합니다.
    </p>
  </header>

  <?php if ($error): ?>
    <div class="glass-card rounded-xl p-stack-md max-w-2xl mx-auto border-l-4 border-error mb-stack-md">
      <p class="text-error"><?= htmlspecialchars($error) ?></p>
    </div>
  <?php endif; ?>

  <?php if ($result === null): ?>
    <div class="max-w-2xl mx-auto">
      <form method="post" data-loading="topic-loading">
        <input type="hidden" name="topic" id="topic-input" value="<?= htmlspecialchars($topic) ?>"/>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-stack-md">
          <?php foreach ($topics as $key => [$icon, $label]): ?>
            <button type="button" data-topic="<?= $key ?>"
              class="topic-chip glass-card rounded-xl p-5 flex flex-col items-center gap-2 transition-all <?= $topic === $key ? 'selected' : '' ?>">
              <span class="material-symbols-outlined text-primary text-3xl"><?= $icon ?></span>
              <span><?= $label ?></span>
            </button>
          <?php endforeach; ?>
        </div>
        <div class="glass-card rounded-xl p-stack-md">
          <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">당신의 질문</label>
          <textarea name="question" rows="3" required placeholder="예) 그 사람과의 관계는 앞으로 어떻게 흘러갈까요?"
            class="mt-2 w-full bg-surface-container/60 border border-outline/30 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0 resize-none"><?= htmlspecialchars($question) ?></textarea>
          <button type="submit" id="topic-submit" class="btn-gold w-full mt-4 py-3 rounded-full font-bold" <?= $topic === '' ? 'disabled' : '' ?>>
            <?= $topic === '' ? '주제를 먼저 선택하세요' : '카드 뽑기' ?>
          </button>
        </div>
      </form>
      <div id="topic-loading" class="hidden flex-col items-center gap-4 py-stack-lg">
        <span class="material-symbols-outlined text-primary text-6xl moon-loader" style="font-variation-settings:'FILL' 1;">dark_mode</span>
        <p class="text-on-surface-variant">카드에 질문을 전하는 중입니다...</p>
      </div>
    </div>
  <?php else: ?>
    <div class="flex justify-center gap-gutter flex-wrap mb-stack-lg">
      <?php foreach ($cards as $c): ?>
        <div class="tarot-card preflip w-28 h-44">
          <div class="tarot-inner">
            <div class="tarot-face bg-surface-container border border-primary/40 flex items-center justify-center">
              <span class="material-symbols-outlined text-primary/60 text-4xl">auto_awesome</span>
            </div>
            <div class="tarot-face tarot-back bg-gradient-to-b from-surface-container-high to-surface-container border border-tertiary/60 flex flex-col items-center justify-center gap-2 p-2"
                 style="box-shadow:0 0 20px rgba(212,175,55,0.4)">
              <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">star</span>
              <span class="text-primary font-headline text-center text-sm"><?= htmlspecialchars(card_ko($c)) ?></span>
              <span class="text-on-surface-variant text-[10px] uppercase tracking-wider text-center"><?= htmlspecialchars($c) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="glass-card rounded-xl p-stack-md max-w-3xl mx-auto border-l-4 border-tertiary">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-tertiary">auto_stories</span>
        <span class="font-label-sm text-label-sm text-tertiary uppercase tracking-widest"><?= htmlspecialchars(topic_label($topic)) ?> 해석</span>
      </div>
      <p class="text-on-surface-variant text-sm mb-3">Q. <?= htmlspecialchars($question) ?></p>
      <p class="font-body text-body-lg text-on-surface leading-relaxed whitespace-pre-line"><?= htmlspecialchars($result) ?></p>
    </div>
    <div class="text-center mt-stack-md flex justify-center gap-4">
      <a href="topic.php" class="border border-primary/40 text-primary px-6 py-3 rounded-full hover:bg-primary/10 transition-colors">새 질문하기</a>
      <a href="history.php" class="btn-gold px-6 py-3 rounded-full font-bold">상담 기록 보기</a>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

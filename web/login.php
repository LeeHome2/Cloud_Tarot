<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r = do_login($_POST['username'] ?? '', $_POST['password'] ?? '');
    if (is_array($r)) { header('Location: index.php'); exit; }
    $error = $r;
}
$page_title = '클라우드 타로 - 로그인';
$minimal = true;
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-md mx-auto px-margin-mobile py-stack-lg">
  <div class="glass-card rounded-xl p-8">
    <div class="text-center mb-stack-md">
      <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings:'FILL' 1;">cloud_queue</span>
      <h1 class="font-headline text-headline-lg mt-2">클라우드 타로</h1>
      <p class="text-on-surface-variant text-sm mt-1">당신의 운명을 비추는 별빛 속으로</p>
    </div>
    <form method="post" class="space-y-4">
      <div>
        <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">아이디</label>
        <input name="username" type="text" required placeholder="아이디를 입력하세요"
          class="mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0"/>
      </div>
      <div>
        <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">비밀번호</label>
        <input name="password" type="password" required placeholder="비밀번호를 입력하세요"
          class="mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0"/>
      </div>
      <?php if ($error): ?><p class="text-error text-sm"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <button type="submit" class="btn-gold w-full py-3 rounded-full font-bold uppercase tracking-widest">로그인</button>
    </form>
    <div class="text-center mt-stack-md">
      <a href="signup.php" class="text-on-surface-variant hover:text-primary text-sm transition-colors">회원가입으로 이동 →</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

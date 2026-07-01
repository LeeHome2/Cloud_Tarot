<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';
$birth_date = $_POST['birth_date'] ?? '';
$gender = $_POST['gender'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r = do_signup($_POST['username'] ?? '', $_POST['password'] ?? '', $_POST['name'] ?? '', $birth_date, $gender);
    if (is_array($r)) { header('Location: index.php'); exit; }
    $error = $r;
}
$page_title = '클라우드 타로 - 회원가입';
$minimal = true;
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-md mx-auto px-margin-mobile py-stack-lg">
  <div class="glass-card rounded-xl p-8">
    <div class="text-center mb-stack-md">
      <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings:'FILL' 1;">cloud_queue</span>
      <h1 class="font-headline text-headline-lg mt-2">회원가입</h1>
      <p class="text-on-surface-variant text-sm mt-1">구름 너머 당신의 별빛을 비추는 신비로운 여정</p>
    </div>
    <form method="post" class="space-y-4">
      <div>
        <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">이름</label>
        <input name="name" type="text" required placeholder="이름을 입력하세요"
          class="mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0"/>
      </div>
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
      <div>
        <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">생년월일</label>
        <input name="birth_date" type="date" required value="<?= htmlspecialchars($birth_date) ?>"
          class="mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0"/>
      </div>
      <div>
        <label class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">성별</label>
        <select name="gender" required
          class="mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0">
          <option value="">선택하세요</option>
          <option value="M" <?= $gender === 'M' ? 'selected' : '' ?>>남성</option>
          <option value="F" <?= $gender === 'F' ? 'selected' : '' ?>>여성</option>
          <option value="OTHER" <?= $gender === 'OTHER' ? 'selected' : '' ?>>기타</option>
        </select>
      </div>
      <?php if ($error): ?><p class="text-error text-sm"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <button type="submit" class="btn-gold w-full py-3 rounded-full font-bold uppercase tracking-widest">회원가입</button>
    </form>
    <div class="text-center mt-stack-md">
      <a href="login.php" class="text-on-surface-variant hover:text-primary text-sm transition-colors">← 로그인으로 돌아가기</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

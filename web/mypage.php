<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$me        = current_user();
$error     = '';
$success   = '';
$openModal = '';   // 에러 시 다시 열 모달 (password | delete)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $r = do_update_profile(
            $me['id'],
            $_POST['username'] ?? '',
            $_POST['name'] ?? '',
            $_POST['birth_date'] ?? '',
            $_POST['gender'] ?? ''
        );
        if ($r === true) { $success = '회원정보가 수정되었습니다.'; $me = current_user(); }
        else $error = $r;
    } elseif ($action === 'password') {
        $r = do_change_password(
            $me['id'],
            $_POST['current_password'] ?? '',
            $_POST['new_password'] ?? ''
        );
        if ($r === true) $success = '비밀번호가 변경되었습니다.';
        else { $error = $r; $openModal = 'password'; }
    } elseif ($action === 'delete') {
        $r = do_delete_account($me['id'], $_POST['password'] ?? '');
        if ($r === true) { header('Location: login.php'); exit; }
        else { $error = $r; $openModal = 'delete'; }
    }
}

// 현재 회원정보 로딩(DB). 데모 모드면 세션 값으로 폴백.
$profile = ['username' => $me['username'] ?? '', 'name' => $me['name'] ?? '', 'birth_date' => '', 'gender' => ''];
$pdo = db();
if ($pdo !== null) {
    $stmt = $pdo->prepare('SELECT username, name, birth_date, gender FROM users WHERE id = ?');
    $stmt->execute([$me['id']]);
    $row = $stmt->fetch();
    if ($row) $profile = $row;
}

$page_title = '클라우드 타로 - 마이페이지';
$active = '';
include __DIR__ . '/includes/header.php';

$input_cls = 'mt-1 w-full bg-surface-container/60 border-0 border-b border-outline/40 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-0';
$label_cls = 'font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest';
?>
<section class="max-w-md mx-auto px-margin-mobile py-stack-lg space-y-6">
  <div class="text-center mb-stack-md">
    <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings:'FILL' 1;">account_circle</span>
    <h1 class="font-headline text-headline-lg mt-2">마이페이지</h1>
    <p class="text-on-surface-variant text-sm mt-1">내 정보를 관리하세요</p>
  </div>

  <?php if ($success): ?><p class="text-primary text-sm text-center"><?= htmlspecialchars($success) ?></p><?php endif; ?>
  <?php if ($error && $openModal === ''): ?><p class="text-error text-sm text-center"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <!-- 회원정보 수정 -->
  <div class="glass-card rounded-xl p-8">
    <h2 class="font-headline text-headline-md mb-4">회원정보 수정</h2>
    <form method="post" class="space-y-4">
      <input type="hidden" name="action" value="profile"/>
      <div>
        <label class="<?= $label_cls ?>">아이디</label>
        <input name="username" type="text" required value="<?= htmlspecialchars($profile['username']) ?>" class="<?= $input_cls ?>"/>
      </div>
      <div>
        <label class="<?= $label_cls ?>">이름</label>
        <input name="name" type="text" required value="<?= htmlspecialchars($profile['name']) ?>" class="<?= $input_cls ?>"/>
      </div>
      <div>
        <label class="<?= $label_cls ?>">생년월일</label>
        <input name="birth_date" type="date" required min="1900-01-01" max="2100-12-31" value="<?= htmlspecialchars($profile['birth_date']) ?>" class="<?= $input_cls ?>"/>
      </div>
      <div>
        <label class="<?= $label_cls ?>">성별</label>
        <select name="gender" required class="<?= $input_cls ?>">
          <option value="M"     <?= $profile['gender']==='M'?'selected':'' ?>>남성</option>
          <option value="F"     <?= $profile['gender']==='F'?'selected':'' ?>>여성</option>
          <option value="OTHER" <?= $profile['gender']==='OTHER'?'selected':'' ?>>기타</option>
        </select>
      </div>
      <button type="submit" class="btn-gold w-full py-3 rounded-full font-bold uppercase tracking-widest">정보 수정</button>
    </form>
  </div>

  <!-- 계정 관리 버튼 (팝업 열기) -->
  <div class="glass-card rounded-xl p-8 space-y-3">
    <h2 class="font-headline text-headline-md mb-2">계정 관리</h2>
    <button type="button" onclick="openModal('modal-password')"
      class="w-full py-3 rounded-full font-bold uppercase tracking-widest border border-primary/50 text-primary hover:bg-primary/10 transition-colors">비밀번호 변경</button>
    <button type="button" onclick="openModal('modal-delete')"
      class="w-full py-3 rounded-full font-bold uppercase tracking-widest bg-error/20 text-error border border-error/50 hover:bg-error/30 transition-colors">회원탈퇴</button>
  </div>

  <div class="text-center">
    <a href="index.php" class="text-on-surface-variant hover:text-primary text-sm transition-colors">← 홈으로 돌아가기</a>
  </div>
</section>

<!-- ===== 비밀번호 변경 모달 ===== -->
<div id="modal-password" class="modal-overlay fixed inset-0 z-[100] hidden items-center justify-center bg-black/70 backdrop-blur-sm px-4" onclick="if(event.target===this)closeModal('modal-password')">
  <div class="glass-card rounded-xl p-8 w-full max-w-md">
    <div class="flex justify-between items-center mb-4">
      <h2 class="font-headline text-headline-md">비밀번호 변경</h2>
      <button type="button" onclick="closeModal('modal-password')" class="text-on-surface-variant hover:text-primary text-2xl leading-none">&times;</button>
    </div>
    <?php if ($error && $openModal === 'password'): ?><p class="text-error text-sm mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="space-y-4">
      <input type="hidden" name="action" value="password"/>
      <div>
        <label class="<?= $label_cls ?>">현재 비밀번호</label>
        <input name="current_password" type="password" required placeholder="현재 비밀번호" class="<?= $input_cls ?>"/>
      </div>
      <div>
        <label class="<?= $label_cls ?>">새 비밀번호</label>
        <input name="new_password" type="password" required placeholder="새 비밀번호" class="<?= $input_cls ?>"/>
      </div>
      <button type="submit" class="btn-gold w-full py-3 rounded-full font-bold uppercase tracking-widest">변경하기</button>
    </form>
  </div>
</div>

<!-- ===== 회원탈퇴 모달 ===== -->
<div id="modal-delete" class="modal-overlay fixed inset-0 z-[100] hidden items-center justify-center bg-black/70 backdrop-blur-sm px-4" onclick="if(event.target===this)closeModal('modal-delete')">
  <div class="glass-card rounded-xl p-8 w-full max-w-md border border-error/40">
    <div class="flex justify-between items-center mb-2">
      <h2 class="font-headline text-headline-md text-error">회원탈퇴</h2>
      <button type="button" onclick="closeModal('modal-delete')" class="text-on-surface-variant hover:text-primary text-2xl leading-none">&times;</button>
    </div>
    <p class="text-on-surface-variant text-sm mb-4">탈퇴 시 계정과 모든 상담 기록이 삭제되며 복구할 수 없습니다.</p>
    <?php if ($error && $openModal === 'delete'): ?><p class="text-error text-sm mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="space-y-4" onsubmit="return confirm('정말 탈퇴하시겠습니까? 모든 기록이 삭제됩니다.');">
      <input type="hidden" name="action" value="delete"/>
      <div>
        <label class="<?= $label_cls ?>">비밀번호 확인</label>
        <input name="password" type="password" required placeholder="비밀번호를 입력하세요" class="<?= $input_cls ?>"/>
      </div>
      <button type="submit" class="w-full py-3 rounded-full font-bold uppercase tracking-widest bg-error/20 text-error border border-error/50 hover:bg-error/30 transition-colors">탈퇴하기</button>
    </form>
  </div>
</div>

<script>
  function openModal(id){ document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
  function closeModal(id){ document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
  document.addEventListener('keydown', function(e){
    if(e.key==='Escape'){ document.querySelectorAll('.modal-overlay').forEach(function(m){ m.classList.add('hidden'); m.classList.remove('flex'); }); }
  });
  <?php if ($openModal): ?>openModal('modal-<?= $openModal ?>');<?php endif; ?>
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>

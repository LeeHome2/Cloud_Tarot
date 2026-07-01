<?php
// ===== 공통 헤더 =====
// 각 페이지에서 $page_title, $active(네비키), $minimal(로그인/회원가입 시 true) 설정 가능
require_once __DIR__ . '/auth.php';
$page_title = $page_title ?? '클라우드 타로';
$active     = $active ?? '';
$minimal    = $minimal ?? false;
$me         = current_user();
function nav_cls($key, $active) {
    return $key === $active
        ? 'text-primary border-b-2 border-primary pb-1 font-headline text-body-md'
        : 'text-on-surface-variant hover:text-primary transition-colors font-headline text-body-md';
}
?>
<!DOCTYPE html>
<html class="dark" lang="ko">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?= htmlspecialchars($page_title) ?></title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+KR:wght@400;500;600;700&amp;family=Noto+Sans+KR:wght@400;500;700&amp;family=Be+Vietnam+Pro:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script>
  tailwind.config = {
    darkMode: "class",
    theme: { extend: {
      colors: {
        "on-surface-variant":"#d0c5af","on-tertiary-fixed":"#2a0251","primary-fixed":"#ffe088",
        "secondary-fixed-dim":"#cbc1eb","on-secondary-fixed":"#1d1636","surface-container":"#1d1e32",
        "surface-variant":"#323348","secondary":"#cbc1eb","inverse-on-surface":"#2e2f43",
        "secondary-container":"#494265","on-tertiary-container":"#56357d","tertiary-fixed-dim":"#dab9ff",
        "on-surface":"#e1e0fb","primary-fixed-dim":"#e9c349","surface-bright":"#37374d",
        "on-tertiary-fixed-variant":"#57367f","on-primary":"#3c2f00","inverse-surface":"#e1e0fb",
        "surface-dim":"#111225","surface-container-highest":"#323348","on-tertiary":"#401e67",
        "outline-variant":"#4d4635","on-secondary-fixed-variant":"#494265","surface-tint":"#e9c349",
        "surface-container-high":"#27283d","secondary-fixed":"#e7deff","inverse-primary":"#735c00",
        "on-error":"#690005","on-primary-container":"#554300","surface-container-lowest":"#0b0c1f",
        "tertiary-fixed":"#eedbff","on-secondary-container":"#b9afd8","outline":"#99907c",
        "on-secondary":"#332c4d","tertiary-container":"#c8a3f4","background":"#111225",
        "on-primary-fixed-variant":"#574500","primary-container":"#d4af37","error-container":"#93000a",
        "tertiary":"#e0c3ff","surface":"#111225","on-error-container":"#ffdad6","primary":"#f2ca50",
        "on-primary-fixed":"#241a00","on-background":"#e1e0fb","surface-container-low":"#191a2d","error":"#ffb4ab"
      },
      borderRadius:{ "DEFAULT":"0.75rem","lg":"1rem","xl":"1.5rem","full":"9999px" },
      spacing:{ "gutter":"24px","stack-lg":"48px","unit":"8px","stack-md":"24px","stack-sm":"12px","container-max":"1200px","margin-mobile":"20px" },
      fontFamily:{ "headline":["Noto Serif KR","serif"],"body":["Be Vietnam Pro","Noto Sans KR","sans-serif"] },
      fontSize:{
        "headline-xl":["48px",{lineHeight:"1.2",letterSpacing:"-0.02em",fontWeight:"700"}],
        "headline-lg":["32px",{lineHeight:"1.3",fontWeight:"600"}],
        "headline-md":["24px",{lineHeight:"1.4",fontWeight:"500"}],
        "body-lg":["18px",{lineHeight:"1.6",fontWeight:"400"}],
        "body-md":["16px",{lineHeight:"1.6",fontWeight:"400"}],
        "label-sm":["12px",{lineHeight:"1",letterSpacing:"0.1em",fontWeight:"600"}]
      }
    }}
  }
</script>
<link rel="stylesheet" href="css/style.css"/>
</head>
<body class="text-body-md antialiased">
<div class="stardust" id="stardust-canvas"></div>

<?php if (!$minimal): ?>
<header id="site-header" class="bg-surface/30 backdrop-blur-xl sticky top-0 z-50 border-b border-primary/30 shadow-[0_0_15px_rgba(212,175,55,0.1)] transition-all duration-300">
  <div class="flex justify-between items-center px-gutter py-4 max-w-container-max mx-auto">
    <a href="index.php" class="font-headline text-headline-lg text-primary-fixed flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">cloud_queue</span>
      클라우드 타로
    </a>
    <nav class="hidden md:flex items-center gap-8">
      <a class="<?= nav_cls('daily',$active) ?>"   href="daily.php">오늘의 타로</a>
      <a class="<?= nav_cls('topic',$active) ?>"   href="topic.php">주제별 타로</a>
      <a class="<?= nav_cls('history',$active) ?>" href="history.php">상담 기록</a>
    </nav>
    <div class="flex items-center gap-3">
      <?php if ($me): ?>
        <a href="mypage.php" class="hidden md:inline text-on-surface-variant hover:text-primary text-sm transition-colors"><?= htmlspecialchars($me['name']) ?>님</a>
        <a href="logout.php" class="hover:bg-primary/10 rounded-xl px-3 py-2 transition-all text-primary text-sm flex items-center gap-1">
          <span class="material-symbols-outlined text-primary text-xl">logout</span><span>로그아웃</span></a>
      <?php else: ?>
        <a href="login.php" class="hover:bg-primary/10 rounded-xl px-3 py-2 transition-all text-primary text-sm flex items-center gap-1">
          <span class="material-symbols-outlined text-primary text-xl">login</span><span>로그인</span></a>
      <?php endif; ?>
      <?php 
        $server_id = getenv('SERVER_ID') ?: 'Server-1';
      ?>
      <span class="hidden md:inline text-xs px-2 py-1 rounded-full border border-primary/30 text-primary/60">
        <?= htmlspecialchars($server_id) ?>
      </span>
    </div>
  </div>
</header>
<?php endif; ?>

<main class="relative z-10 min-h-screen">

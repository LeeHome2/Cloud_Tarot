<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$me = current_user();
$page_title = '클라우드 타로 - 홈';
$active = '';
include __DIR__ . '/includes/header.php';
?>
<section class="max-w-container-max mx-auto px-gutter py-stack-lg flex flex-col items-center text-center">
  <div class="space-y-4 mb-stack-lg">
    <h1 class="font-headline text-headline-xl text-on-surface">
      안녕하세요, <span class="gold-gradient-text"><?= htmlspecialchars($me['name']) ?></span>님
    </h1>
    <p class="font-headline text-headline-md text-on-surface-variant">오늘 어떤 타로를 확인해볼까요?</p>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md w-full max-w-5xl">
    <!-- 오늘의 타로 -->
    <a href="daily.php" class="glass-card rounded-xl p-stack-md relative overflow-hidden group cursor-pointer h-[420px] flex flex-col justify-end text-left">
      <div class="absolute inset-0 opacity-40 group-hover:opacity-60 transition-opacity duration-700 bg-cover bg-center"
        style="background-image:url('https://lh3.googleusercontent.com/aida-public/AB6AXuClKqJXx5yJQ7W6p7NT74W5QhSPF0EH8ccyDK46deJMj0CflJOA5n6wFphqgB5Ysp-sF_fg4du-QuzhLfSgokkvP-9wyuY5x8dxglqC_0Yd-Dt4T5OzATv2a6mGi6zJJjd6YuAzSpvotwJDqi8EZVVL_9UWa3Si1guZWGLBHD2C_qk2021q494LguYNpEOnzPclUn7rJfEJ34_R-YkhONCYkijYrJ8A4Nfw1Y-TAtoU3tG7iSdi1S9m2yn25An-_yjXJN4AG3WYavQl')"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-surface-dim via-surface-dim/40 to-transparent"></div>
      <div class="relative z-10 space-y-3">
        <div class="flex items-center gap-2 mb-2">
          <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1;">shutter_speed</span>
          <span class="font-label-sm text-label-sm text-primary tracking-widest uppercase">DAILY READING</span>
        </div>
        <h3 class="font-headline text-headline-lg text-on-surface">오늘의 타로</h3>
        <p class="text-on-surface-variant opacity-80">하루에 한 번, 나만의 오늘 운세 확인</p>
        <div class="pt-4">
          <span class="btn-gold px-8 py-3 rounded-full font-label-sm text-label-sm tracking-widest inline-flex items-center gap-2">
            확인하기 <span class="material-symbols-outlined">arrow_right_alt</span>
          </span>
        </div>
      </div>
    </a>
    <!-- 주제별 타로 -->
    <a href="topic.php" class="glass-card rounded-xl p-stack-md relative overflow-hidden group cursor-pointer h-[420px] flex flex-col justify-end text-left">
      <div class="absolute inset-0 opacity-40 group-hover:opacity-60 transition-opacity duration-700 bg-cover bg-center"
        style="background-image:url('https://lh3.googleusercontent.com/aida-public/AB6AXuDmM3B1vH0w9BctjbeRDSsjG1WetFQTra37jOcQcRjcxHIv3pgCMBYuGfdswoaErJ_QdtbbRr6ysVJXnIIYp17ImxHy3BY1ZVeNs_PtGSLFxfyUK83GZRFDDMVZPssatVT2kVNwx4dYlLH9AqNujI_EQSIiNHSq50h7159HMr9qqUrRUjArQA77RISUBl0095Q-5oG1hTdH0X0eKcjMuOjPyjE5Yad9sc1pbIPxaln8FNCpP49GdLIEOBZqhqWgCh3fkjM9i_aaH-dV')"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-surface-dim via-surface-dim/40 to-transparent"></div>
      <div class="relative z-10 space-y-3">
        <div class="flex items-center gap-2 mb-2">
          <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1;">explore</span>
          <span class="font-label-sm text-label-sm text-primary tracking-widest uppercase">TOPIC READING</span>
        </div>
        <h3 class="font-headline text-headline-lg text-on-surface">주제별 타로</h3>
        <p class="text-on-surface-variant opacity-80">연애, 학업, 취업, 인간관계 등 고민별 상담</p>
        <div class="pt-4 flex flex-wrap gap-2">
          <span class="bg-primary/10 border border-primary/20 px-3 py-1 rounded-full text-[10px] text-primary-fixed uppercase tracking-tighter">Love</span>
          <span class="bg-primary/10 border border-primary/20 px-3 py-1 rounded-full text-[10px] text-primary-fixed uppercase tracking-tighter">Career</span>
          <span class="bg-primary/10 border border-primary/20 px-3 py-1 rounded-full text-[10px] text-primary-fixed uppercase tracking-tighter">Health</span>
        </div>
      </div>
    </a>
  </div>
</section>
<section class="max-w-container-max mx-auto px-gutter py-stack-lg border-t border-primary/10">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="glass-card p-6 rounded-xl text-center flex flex-col items-center">
      <span class="material-symbols-outlined text-primary text-4xl mb-4">nights_stay</span>
      <h4 class="font-headline text-headline-md mb-2">심야의 지혜</h4>
      <p class="text-on-surface-variant text-sm">밤 11시부터 새벽 3시까지,<br/>더욱 깊은 통찰을 얻으세요.</p>
    </div>
    <a href="history.php" class="glass-card p-6 rounded-xl text-center flex flex-col items-center">
      <span class="material-symbols-outlined text-primary text-4xl mb-4">history_edu</span>
      <h4 class="font-headline text-headline-md mb-2">기록된 운명</h4>
      <p class="text-on-surface-variant text-sm">지난 상담 기록을 통해<br/>삶의 흐름을 파악해보세요.</p>
    </a>
    <div class="glass-card p-6 rounded-xl text-center flex flex-col items-center">
      <span class="material-symbols-outlined text-primary text-4xl mb-4">diamond</span>
      <h4 class="font-headline text-headline-md mb-2">특별한 안내</h4>
      <p class="text-on-surface-variant text-sm">당신만을 위한 수호 카드를<br/>매주 새롭게 발견하세요.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? '';
$flash = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173d37">
  <title><?= h($pageTitle) ?> · PhishGuard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>">
</head>
<body class="app-body">
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= h(url('dashboard.php')) ?>"><span class="brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8 20 6v5.6c0 5.1-3.5 8.3-8 10.2-4.5-1.9-8-5.1-8-10.2V6l8-3.2Z"/><path d="m8.5 12.2 2.3 2.2 4.8-5"/></svg></span><span>Phish<span>Guard</span></span></a>
    <div class="sidebar-label">WORKSPACE</div>
    <nav class="side-nav">
      <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= h(url('dashboard.php')) ?>"><span class="nav-icon">⌂</span> Dashboard</a>
      <a class="<?= $activePage === 'learning' ? 'active' : '' ?>" href="<?= h(url('my-learning.php')) ?>"><span class="nav-icon">▤</span> My learning</a>
      <a class="<?= $activePage === 'catalog' ? 'active' : '' ?>" href="<?= h(url('courses.php')) ?>"><span class="nav-icon">⌕</span> Find courses</a>
    </nav>
    <div class="sidebar-label second-label">YOUR SECURITY</div>
    <div class="side-note"><div class="side-note-icon">✦</div><strong>Stay sharp, stay safe.</strong><p>Practice a little each day to keep your security instincts strong.</p></div>
    <div class="sidebar-user">
      <div class="avatar"><?= h(initials($user ?? [])) ?></div>
      <div class="sidebar-user-copy"><strong><?= h(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></strong><span><?= h($user['username'] ?? '') ?></span></div>
      <form method="post" action="<?= h(url('logout.php')) ?>" class="logout-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button title="Sign out" aria-label="Sign out">↪</button></form>
    </div>
  </aside>
  <main class="main-area">
    <header class="topbar"><div class="topbar-left"><button class="mobile-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('sidebar-open')" aria-label="Toggle menu">☰</button><h1><?= h($pageTitle) ?></h1></div><div class="topbar-right"><span class="secure-chip"><span class="secure-dot"></span> Secure learning space</span><div class="top-avatar"><?= h(initials($user ?? [])) ?></div></div></header>
    <div class="content-wrap">
      <?php if ($flash): ?><div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>

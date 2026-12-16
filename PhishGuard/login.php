<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
if (current_user()) redirect('dashboard.php');
$error = '';
$identifier = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($identifier === '' || $password === '') {
        $error = 'Enter your username or email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, first_name, last_name, username, email, password_hash FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute(['username' => $identifier, 'email' => $identifier]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            unset($user['password_hash']);
            $_SESSION['user'] = $user;
            set_flash('Welcome back, ' . $user['first_name'] . '. You are signed in.', 'success');
            redirect('dashboard.php');
        }
        $error = 'The username/email or password is incorrect.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173d37"><title>Welcome back · PhishGuard</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>"></head>
<body class="auth-body"><main class="auth-layout"><section class="auth-visual"><a class="brand brand-light" href="<?= h(url('login.php')) ?>"><span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M12 2.8 20 6v5.6c0 5.1-3.5 8.3-8 10.2-4.5-1.9-8-5.1-8-10.2V6l8-3.2Z"/><path d="m8.5 12.2 2.3 2.2 4.8-5"/></svg></span><span>Phish<span>Guard</span></span></a><div class="visual-copy"><div class="visual-icon">⌑</div><div class="eyebrow light-eyebrow">YOUR HUMAN FIREWALL</div><h1>Think twice.<br>Click once.</h1><p>Build the instincts to spot phishing, protect your information, and stay one step ahead of attackers.</p></div><div class="visual-foot"><span></span> Security awareness, made practical.</div></section><section class="auth-panel"><div class="auth-card"><a class="brand mobile-brand" href="<?= h(url('login.php')) ?>"><span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M12 2.8 20 6v5.6c0 5.1-3.5 8.3-8 10.2-4.5-1.9-8-5.1-8-10.2V6l8-3.2Z"/><path d="m8.5 12.2 2.3 2.2 4.8-5"/></svg></span><span>Phish<span>Guard</span></span></a><div class="auth-kicker"><span class="kicker-icon">▣</span> SECURE MEMBER ACCESS</div><h2>Welcome back.</h2><p class="auth-subtitle">Sign in to continue your security training.</p>
<?php if ($error): ?><div class="form-alert"><?= h($error) ?></div><?php endif; ?>
<?php if ($flash = get_flash()): ?><div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><label for="identifier">Username or email</label><input id="identifier" name="identifier" type="text" autocomplete="username" required value="<?= h($identifier) ?>" placeholder="Enter your username or email"><div class="label-row"><label for="password">Password</label><span class="muted-small">Use your account password</span></div><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password"><button class="btn btn-primary btn-wide" type="submit">Sign in securely <span>→</span></button></form><div class="auth-divider"><span>NEW TO PHISHGUARD?</span></div><a class="btn btn-outline btn-wide" href="<?= h(url('register.php')) ?>">Create an account</a><div class="auth-smallprint">By continuing, you agree to use PhishGuard for security awareness training.<br><span>Privacy</span> · <span>Help center</span> · © <?= date('Y') ?> PhishGuard</div></div></section></main></body></html>

<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
if (current_user()) redirect('dashboard.php');
$error = '';
$values = ['first_name'=>'','last_name'=>'','username'=>'','email'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (mb_strlen($values['first_name']) < 2 || mb_strlen($values['last_name']) < 2) {
        $error = 'Enter your first and last name (at least 2 characters each).';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $values['username'])) {
        $error = 'Your username must be 3–40 characters and use letters, numbers, dots, dashes, or underscores.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $error = 'Use at least 8 characters, including an uppercase letter, a number, and a special character.';
    } elseif ($password !== $confirm) {
        $error = 'Your passwords do not match.';
    } else {
        $check = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
        $check->execute([$values['username'], $values['email']]);
        $existing = $check->fetch();
        if ($existing) {
            $error = strcasecmp($existing['username'], $values['username']) === 0 ? 'That username is already taken. Choose another one.' : 'An account with that email address already exists.';
        } else {
            $insert = $pdo->prepare('INSERT INTO users (first_name, last_name, username, email, password_hash) VALUES (?, ?, ?, ?, ?)');
            try {
                $insert->execute([$values['first_name'], $values['last_name'], $values['username'], $values['email'], password_hash($password, PASSWORD_DEFAULT)]);
                $id = (int)$pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user'] = ['id'=>$id,'first_name'=>$values['first_name'],'last_name'=>$values['last_name'],'username'=>$values['username'],'email'=>$values['email']];
                set_flash('Your account is ready. Welcome to PhishGuard!', 'success');
                redirect('dashboard.php');
            } catch (PDOException $e) {
                $error = 'We could not create the account. Check whether the username or email is already in use.';
            }
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173d37"><title>Create account · PhishGuard</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>"></head><body class="auth-body"><main class="auth-layout"><section class="auth-visual"><a class="brand brand-light" href="<?= h(url('login.php')) ?>"><span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M12 2.8 20 6v5.6c0 5.1-3.5 8.3-8 10.2-4.5-1.9-8-5.1-8-10.2V6l8-3.2Z"/><path d="m8.5 12.2 2.3 2.2 4.8-5"/></svg></span><span>Phish<span>Guard</span></span></a><div class="visual-copy"><div class="visual-icon">✦</div><div class="eyebrow light-eyebrow">YOUR HUMAN FIREWALL</div><h1>Make safer<br>clicks a habit.</h1><p>Create your secure profile and start practicing the skills that help protect your information.</p></div><div class="visual-foot"><span></span> Security awareness, made practical.</div></section><section class="auth-panel"><div class="auth-card auth-card-wide"><a class="brand mobile-brand" href="<?= h(url('login.php')) ?>"><span class="brand-mark"><svg viewBox="0 0 24 24"><path d="M12 2.8 20 6v5.6c0 5.1-3.5 8.3-8 10.2-4.5-1.9-8-5.1-8-10.2V6l8-3.2Z"/><path d="m8.5 12.2 2.3 2.2 4.8-5"/></svg></span><span>Phish<span>Guard</span></span></a><div class="auth-kicker"><span class="kicker-icon">✧</span> CREATE YOUR SECURE PROFILE</div><h2>Join PhishGuard.</h2><p class="auth-subtitle">Start building safer online habits today.</p><?php if ($error): ?><div class="form-alert"><?= h($error) ?></div><?php endif; ?><form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><div class="form-two"><div><label for="first_name">First name</label><input id="first_name" name="first_name" autocomplete="given-name" required value="<?= h($values['first_name']) ?>" placeholder="Alex"></div><div><label for="last_name">Last name</label><input id="last_name" name="last_name" autocomplete="family-name" required value="<?= h($values['last_name']) ?>" placeholder="Johnson"></div></div><div><label for="username">Username</label><input id="username" name="username" autocomplete="username" required value="<?= h($values['username']) ?>" placeholder="alexjohnson"><small>3–40 characters; letters, numbers, dots, dashes, underscores.</small></div><div><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= h($values['email']) ?>" placeholder="alex@example.com"></div><div><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" required placeholder="Create a strong password"><small>At least 8 characters with an uppercase letter, number, and special character.</small></div><div><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required placeholder="Enter your password again"></div><button class="btn btn-primary btn-wide" type="submit">Create account <span>→</span></button></form><div class="auth-switch">Already have an account? <a href="<?= h(url('login.php')) ?>">Sign in</a></div><div class="auth-smallprint">Your password is securely hashed before it is stored.<br>© <?= date('Y') ?> PhishGuard</div></div></section></main></body></html>

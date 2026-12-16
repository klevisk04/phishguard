<?php
declare(strict_types=1);

function h(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_base_path(): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(dirname($script), '/.');
    return $dir === '/' ? '' : $dir;
}

function url(string $path = ''): string {
    return app_base_path() . '/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        set_flash('Please sign in to access your learning area.', 'info');
        redirect('login.php');
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Your form session expired. Go back, refresh the page, and try again.');
    }
}

function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function initials(array $user): string {
    $first = mb_substr((string)($user['first_name'] ?? 'P'), 0, 1);
    $last = mb_substr((string)($user['last_name'] ?? 'G'), 0, 1);
    return mb_strtoupper($first . $last);
}

function course_progress(PDO $pdo, int $userId, int $courseId): int {
    $q = $pdo->prepare('SELECT COUNT(*) FROM lessons WHERE course_id = ?');
    $q->execute([$courseId]);
    $total = (int)$q->fetchColumn();
    if ($total === 0) return 0;
    $q = $pdo->prepare('SELECT COUNT(*) FROM lesson_completions lc INNER JOIN lessons l ON l.id = lc.lesson_id WHERE lc.user_id = ? AND l.course_id = ?');
    $q->execute([$userId, $courseId]);
    return (int)round(((int)$q->fetchColumn() / $total) * 100);
}

function is_enrolled(PDO $pdo, int $userId, int $courseId): bool {
    $q = $pdo->prepare('SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?');
    $q->execute([$userId, $courseId]);
    return (bool)$q->fetchColumn();
}

function render_content(string $content): void {
    $paragraphs = preg_split('/\R\s*\R/', trim($content)) ?: [];
    foreach ($paragraphs as $paragraph) {
        $paragraph = trim($paragraph);
        if ($paragraph === '') continue;
        echo '<p>' . nl2br(h($paragraph)) . '</p>';
    }
}

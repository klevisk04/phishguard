<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['id'];
$courseId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$q = $pdo->prepare("SELECT * FROM courses WHERE id=? AND status='published'"); $q->execute([$courseId]); $course = $q->fetch();
if (!$course) { http_response_code(404); $pageTitle='Course not found'; $activePage='catalog'; require __DIR__.'/includes/header.php'; echo '<div class="empty-state"><h2>Course not found</h2><a class="btn btn-primary" href="'.h(url('courses.php')).'">Back to courses</a></div>'; require __DIR__.'/includes/footer.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'enroll') {
        $insert = $pdo->prepare('INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)');
        $insert->execute([$userId, $courseId]);
        set_flash('You are enrolled in ' . $course['title'] . '. Your progress will be saved automatically.', 'success');
        redirect('course.php?id=' . $courseId);
    }
}
$enrolled = is_enrolled($pdo, $userId, $courseId);
$q = $pdo->prepare('SELECT l.*, EXISTS(SELECT 1 FROM lesson_completions lc WHERE lc.lesson_id=l.id AND lc.user_id=?) AS completed FROM lessons l WHERE l.course_id=? ORDER BY l.lesson_order');
$q->execute([$userId,$courseId]); $lessons = $q->fetchAll();
$progress = $enrolled ? course_progress($pdo, $userId, $courseId) : 0;
$firstLesson = $lessons[0]['id'] ?? 0;
$pageTitle = $course['title']; $activePage = $enrolled ? 'learning' : 'catalog'; require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="<?= h(url($enrolled ? 'my-learning.php' : 'courses.php')) ?>">← <?= $enrolled ? 'Back to my learning' : 'Back to course catalog' ?></a>
<section class="course-hero course-hero-<?= h($course['accent']) ?>"><div class="course-hero-copy"><div class="eyebrow hero-eyebrow"><?= h(strtoupper($course['category'])) ?> · <?= h(strtoupper($course['level'])) ?></div><h2><?= h($course['title']) ?></h2><p><?= h($course['description']) ?></p><div class="hero-facts"><span>▤ <?= count($lessons) ?> lessons</span><span>◷ <?= h($course['duration']) ?></span><span>✦ Free demo course</span></div><?php if ($enrolled): ?><div class="hero-progress"><div class="progress-meta"><span>Your progress</span><b><?= $progress ?>%</b></div><div class="progress-track progress-track-light"><span style="width:<?= $progress ?>%"></span></div></div><?php else: ?><form method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="enroll"><button class="btn btn-lime" type="submit">Enroll in this course <span>→</span></button></form><?php endif; ?></div><div class="course-hero-art"><?= h($course['icon']) ?></div></section>
<section class="section-block lesson-outline"><div class="section-heading"><div><div class="eyebrow">COURSE CONTENT</div><h3>What you'll learn</h3></div><span class="outline-count"><?= count($lessons) ?> lessons</span></div><div class="lesson-list"><?php foreach ($lessons as $index => $lesson): ?><div class="lesson-row"><div class="lesson-number <?= $lesson['completed'] ? 'lesson-done' : '' ?>"><?= $lesson['completed'] ? '✓' : sprintf('%02d',$index+1) ?></div><div class="lesson-copy"><strong><?= h($lesson['title']) ?></strong><span><?= h($lesson['duration']) ?> · Practical lesson</span></div><?php if ($enrolled): ?><a class="lesson-open" href="<?= h(url('lesson.php?id=' . $lesson['id'])) ?>"><?= $lesson['completed'] ? 'Review' : 'Open lesson' ?> →</a><?php else: ?><span class="lesson-locked">Preview after enrolling</span><?php endif; ?></div><?php endforeach; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>

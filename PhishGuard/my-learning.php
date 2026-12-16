<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['id'];
$q = $pdo->prepare("SELECT c.*, e.enrolled_at, (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS lesson_count, (SELECT COUNT(*) FROM lesson_completions lc INNER JOIN lessons l2 ON l2.id=lc.lesson_id WHERE lc.user_id=? AND l2.course_id=c.id) AS done_count FROM enrollments e INNER JOIN courses c ON c.id=e.course_id WHERE e.user_id=? ORDER BY e.enrolled_at DESC");
$q->execute([$userId,$userId]); $courses = $q->fetchAll();
$pageTitle = 'My learning'; $activePage = 'learning'; require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><div class="eyebrow">YOUR TRAINING</div><h2>My learning.</h2><p>Your enrolled courses, saved progress, and next steps.</p></section>
<?php if (!$courses): ?><section class="empty-state"><div class="empty-icon">▤</div><h3>Your learning space is ready.</h3><p>Enroll in a course to see it here and keep track of your lesson progress.</p><a class="btn btn-primary" href="<?= h(url('courses.php')) ?>">Find a course <span>→</span></a></section><?php else: ?><div class="course-grid"><?php foreach ($courses as $course): $progress = (int)($course['lesson_count'] ? round($course['done_count']/$course['lesson_count']*100) : 0); ?><article class="course-card"><div class="course-art art-<?= h($course['accent']) ?>"><span><?= h($course['icon']) ?></span><small><?= h(strtoupper($course['category'])) ?></small></div><div class="course-card-body"><div class="course-meta"><span class="tag tag-green"><?= $progress === 100 ? 'COMPLETED' : 'IN PROGRESS' ?></span><span><?= h($course['duration']) ?></span></div><h4><?= h($course['title']) ?></h4><p><?= h($course['description']) ?></p><div class="progress-meta"><span><?= (int)$course['done_count'] ?> of <?= (int)$course['lesson_count'] ?> lessons completed</span><b><?= $progress ?>%</b></div><div class="progress-track"><span style="width:<?= $progress ?>%"></span></div><a class="card-action" href="<?= h(url('course.php?id=' . $course['id'])) ?>">Open course <span>→</span></a></div></article><?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

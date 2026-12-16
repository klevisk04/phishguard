<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
$userId = (int)$user['id'];
$q = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE user_id = ?'); $q->execute([$userId]); $enrolledCount = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM lesson_completions WHERE user_id = ?'); $q->execute([$userId]); $completedLessons = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE status = \'published\''); $q->execute(); $availableCount = (int)$q->fetchColumn();
$q = $pdo->prepare("SELECT c.*, e.enrolled_at, (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS lesson_count, (SELECT COUNT(*) FROM lesson_completions lc INNER JOIN lessons l2 ON l2.id=lc.lesson_id WHERE lc.user_id=? AND l2.course_id=c.id) AS done_count FROM enrollments e INNER JOIN courses c ON c.id=e.course_id WHERE e.user_id=? ORDER BY e.enrolled_at DESC LIMIT 3");
$q->execute([$userId, $userId]); $myCourses = $q->fetchAll();
foreach ($myCourses as &$course) $course['progress'] = (int)($course['lesson_count'] ? round($course['done_count'] / $course['lesson_count'] * 100) : 0); unset($course);
$recommended = $pdo->prepare('SELECT c.* FROM courses c WHERE c.status = \'published\' AND NOT EXISTS (SELECT 1 FROM enrollments e WHERE e.course_id=c.id AND e.user_id=?) ORDER BY c.id LIMIT 3');
$recommended->execute([$userId]); $recommendedCourses = $recommended->fetchAll();
$pageTitle = 'Dashboard'; $activePage = 'dashboard'; require __DIR__ . '/includes/header.php';
?>
<section class="welcome-row"><div><div class="eyebrow">YOUR SECURITY JOURNEY</div><h2>Good to see you, <?= h($user['first_name']) ?>.</h2><p>Build your security instincts one practical lesson at a time.</p></div><a class="btn btn-primary" href="<?= h(url('courses.php')) ?>">Explore courses <span>→</span></a></section>
<section class="stats-grid"><article class="stat-card"><div class="stat-icon stat-green">▤</div><div><strong><?= $enrolledCount ?></strong><span>Courses enrolled</span></div></article><article class="stat-card"><div class="stat-icon stat-blue">✓</div><div><strong><?= $completedLessons ?></strong><span>Lessons completed</span></div></article><article class="stat-card"><div class="stat-icon stat-gold">⌕</div><div><strong><?= $availableCount ?></strong><span>Available courses</span></div></article></section>
<?php if ($myCourses): ?>
<section class="section-block"><div class="section-heading"><div><div class="eyebrow">PICK UP WHERE YOU LEFT OFF</div><h3>Continue learning</h3></div><a class="text-link" href="<?= h(url('my-learning.php')) ?>">View my learning →</a></div><div class="course-grid"> <?php foreach ($myCourses as $course): ?><article class="course-card"><div class="course-art art-<?= h($course['accent']) ?>"><span><?= h($course['icon']) ?></span><small><?= h(strtoupper($course['category'])) ?></small></div><div class="course-card-body"><div class="course-meta"><span class="tag tag-green">ENROLLED</span><span><?= h($course['duration']) ?></span></div><h4><?= h($course['title']) ?></h4><p><?= h($course['description']) ?></p><div class="progress-meta"><span><?= (int)$course['done_count'] ?> of <?= (int)$course['lesson_count'] ?> lessons</span><b><?= (int)$course['progress'] ?>%</b></div><div class="progress-track"><span style="width:<?= (int)$course['progress'] ?>%"></span></div><a class="card-action" href="<?= h(url('course.php?id=' . $course['id'])) ?>">Continue course <span>→</span></a></div></article><?php endforeach; ?></div></section>
<?php else: ?>
<section class="empty-learning"><div class="empty-icon">▤</div><div><div class="eyebrow">YOUR TRAINING STARTS HERE</div><h3>You haven't enrolled in a course yet.</h3><p>Choose a short course to start practicing how to spot phishing and stay safe online.</p></div><a class="btn btn-primary" href="<?= h(url('courses.php')) ?>">Browse the course catalog <span>→</span></a></section>
<?php endif; ?>
<section class="section-block"><div class="section-heading"><div><div class="eyebrow">RECOMMENDED FOR YOU</div><h3>Explore your next course</h3></div><a class="text-link" href="<?= h(url('courses.php')) ?>">All courses →</a></div><div class="recommend-row"><?php foreach ($recommendedCourses as $course): ?><a class="recommend-card" href="<?= h(url('course.php?id=' . $course['id'])) ?>"><span class="recommend-icon art-<?= h($course['accent']) ?>"><?= h($course['icon']) ?></span><span class="recommend-copy"><strong><?= h($course['title']) ?></strong><small><?= h($course['level']) ?> · <?= h($course['duration']) ?></small></span><span class="recommend-arrow">→</span></a><?php endforeach; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['id'];
$lessonId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$q = $pdo->prepare('SELECT l.*, c.id AS course_id, c.title AS course_title, c.accent AS course_accent FROM lessons l INNER JOIN courses c ON c.id=l.course_id WHERE l.id=? AND c.status=\'published\'');
$q->execute([$lessonId]); $lesson = $q->fetch();
if (!$lesson || !is_enrolled($pdo, $userId, (int)$lesson['course_id'])) { set_flash('Enroll in the course before opening its lessons.', 'info'); redirect($lesson ? 'course.php?id='.$lesson['course_id'] : 'courses.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'complete') {
        $insert = $pdo->prepare('INSERT IGNORE INTO lesson_completions (user_id, lesson_id) VALUES (?, ?)');
        $insert->execute([$userId, $lessonId]);
        $next = $pdo->prepare('SELECT id FROM lessons WHERE course_id=? AND lesson_order>? ORDER BY lesson_order LIMIT 1');
        $next->execute([$lesson['course_id'], $lesson['lesson_order']]); $nextId = $next->fetchColumn();
        if ($nextId) {
            set_flash('Lesson marked complete. Your progress has been saved.', 'success');
            redirect('lesson.php?id=' . $nextId);
        }
        set_flash('Course completed! Congratulations on finishing ' . $lesson['course_title'] . '.', 'success');
        redirect('course.php?id=' . $lesson['course_id']);
    }
}
$q = $pdo->prepare('SELECT id, lesson_order, title FROM lessons WHERE course_id=? ORDER BY lesson_order'); $q->execute([$lesson['course_id']]); $courseLessons = $q->fetchAll();
$prev = null; $next = null;
foreach ($courseLessons as $i => $item) { if ((int)$item['id'] === $lessonId) { $prev = $courseLessons[$i-1] ?? null; $next = $courseLessons[$i+1] ?? null; break; } }
$q = $pdo->prepare('SELECT id FROM lesson_completions WHERE user_id=? AND lesson_id=?'); $q->execute([$userId,$lessonId]); $isComplete=(bool)$q->fetchColumn();
$pageTitle = 'Lesson ' . (int)$lesson['lesson_order']; $activePage='learning'; require __DIR__ . '/includes/header.php';
?>
<a class="back-link" href="<?= h(url('course.php?id='.$lesson['course_id'])) ?>">← <?= h($lesson['course_title']) ?></a>
<div class="lesson-layout"><aside class="lesson-sidebar"><div class="eyebrow">COURSE CONTENT</div><h3><?= h($lesson['course_title']) ?></h3><div class="lesson-side-list"><?php foreach ($courseLessons as $item): ?><a class="<?= (int)$item['id']===$lessonId?'current':'' ?>" href="<?= h(url('lesson.php?id='.$item['id'])) ?>"><span><?= (int)$item['lesson_order'] ?></span><?= h($item['title']) ?></a><?php endforeach; ?></div></aside><article class="lesson-main"><div class="lesson-topline"><span class="tag tag-green">LESSON <?= (int)$lesson['lesson_order'] ?> OF <?= count($courseLessons) ?></span><span>◷ <?= h($lesson['duration']) ?></span></div><h2><?= h($lesson['title']) ?></h2><div class="lesson-body"><?php render_content($lesson['content']); ?></div><div class="takeaway"><div class="takeaway-icon">✦</div><div><strong>Key takeaway</strong><p><?= h($lesson['key_takeaway']) ?></p></div></div><div class="lesson-controls"><a class="btn btn-outline" href="<?= h(url($prev ? 'lesson.php?id='.$prev['id'] : 'course.php?id='.$lesson['course_id'])) ?>">← <?= $prev ? 'Previous lesson' : 'Course overview' ?></a><?php if (!$isComplete): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="complete"><button class="btn btn-primary" type="submit">Mark complete <?= $next ? '& continue' : '& finish course' ?> <span>→</span></button></form><?php elseif ($next): ?><a class="btn btn-primary" href="<?= h(url('lesson.php?id='.$next['id'])) ?>">Next lesson <span>→</span></a><?php else: ?><a class="btn btn-primary" href="<?= h(url('course.php?id='.$lesson['course_id'])) ?>">View course completion <span>→</span></a><?php endif; ?></div></article></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

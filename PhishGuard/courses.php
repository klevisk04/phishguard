<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
require_login();
$userId = (int)current_user()['id'];
$q = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS lesson_count, EXISTS(SELECT 1 FROM enrollments e WHERE e.course_id=c.id AND e.user_id=?) AS enrolled FROM courses c WHERE c.status='published' ORDER BY c.id");
$q->execute([$userId]); $courses = $q->fetchAll();
$pageTitle = 'Find courses'; $activePage = 'catalog'; require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><div class="eyebrow">THE PHISHGUARD CATALOG</div><h2>Build your security instincts.</h2><p>Short, practical lessons designed to make safer decisions automatic.</p></section>
<div class="catalog-toolbar"><div class="catalog-count"><strong><?= count($courses) ?> courses</strong><span> · All courses are included in this demo</span></div><div class="search-box"><span>⌕</span><input id="courseSearch" type="search" placeholder="Search courses..." oninput="filterCourses()"></div></div>
<div class="course-grid catalog-grid" id="catalogGrid">
<?php foreach ($courses as $course): ?><article class="course-card searchable-course" data-search="<?= h(strtolower($course['title'] . ' ' . $course['description'] . ' ' . $course['category'])) ?>"><div class="course-art art-<?= h($course['accent']) ?>"><span><?= h($course['icon']) ?></span><small><?= h(strtoupper($course['category'])) ?></small></div><div class="course-card-body"><div class="course-meta"><span class="tag tag-green"><?= h(strtoupper($course['level'])) ?></span><span><?= h($course['duration']) ?></span></div><h4><?= h($course['title']) ?></h4><p><?= h($course['description']) ?></p><div class="course-facts"><span>▤ <?= (int)$course['lesson_count'] ?> lessons</span><span>◉ Free demo course</span></div><a class="card-action" href="<?= h(url('course.php?id=' . $course['id'])) ?>"><?= $course['enrolled'] ? 'Open course' : 'View course' ?> <span>→</span></a></div></article><?php endforeach; ?>
</div>
<div id="noCourses" class="no-results" hidden>No courses match your search. Try another keyword.</div>
<script>
function filterCourses(){const q=document.getElementById('courseSearch').value.trim().toLowerCase();let visible=0;document.querySelectorAll('.searchable-course').forEach(card=>{const show=card.dataset.search.includes(q);card.hidden=!show;if(show)visible++;});document.getElementById('noCourses').hidden=visible!==0;}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>

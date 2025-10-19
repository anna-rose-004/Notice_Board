<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
echo '<div class="alert alert-warning">Invalid notice ID.</div>';
require __DIR__ . '/includes/footer.php';
exit;
}


$stmt = $mysqli->prepare("SELECT title, content, created_at FROM notices WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$notice = $res->fetch_assoc();
if (!$notice) {
echo '<div class="alert alert-warning">Notice not found.</div>';
require __DIR__ . '/includes/footer.php';
exit;
}
?>
<h1><?= esc($notice['title']) ?></h1>
<p class="text-muted">Posted: <?= esc($notice['created_at']) ?></p>
<div class="card">
<div class="card-body">
<?= nl2br(esc($notice['content'])) ?>
</div>
</div>


<?php require __DIR__ . '/includes/footer.php'; ?>
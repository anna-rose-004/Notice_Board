<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';


// Fetch latest 5 notices
$stmt = $mysqli->prepare("SELECT id, title, content, created_at FROM notices ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$res = $stmt->get_result();
?>
<h1>Latest Notices</h1>
<?php while ($row = $res->fetch_assoc()): ?>
<div class="card mb-3">
<div class="card-body">
<h5 class="card-title"><?= esc($row['title']) ?></h5>
<p class="card-text"><?= nl2br(esc(strlen($row['content']) > 250 ? substr($row['content'],0,250) . '...' : $row['content'])) ?></p>
<a href="view_notice.php?id=<?= $row['id'] ?>" class="btn btn-primary">Read more</a>
<small class="text-muted float-end">Posted: <?= esc($row['created_at']) ?></small>
</div>
</div>
<?php endwhile; ?>


<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';


// Simple list (no pagination for brevity)
$res = $mysqli->query("SELECT id, title, created_at FROM notices ORDER BY created_at DESC");
?>
<h1>All Notices</h1>
<ul class="list-group">
<?php while ($row = $res->fetch_assoc()): ?>
<li class="list-group-item d-flex justify-content-between align-items-center">
<a href="view_notice.php?id=<?= $row['id'] ?>"><?= esc($row['title']) ?></a>
<span class="badge bg-secondary"><?= esc($row['created_at']) ?></span>
</li>
<?php endwhile; ?>
</ul>


<?php require __DIR__ . '/includes/footer.php'; ?>
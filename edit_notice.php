<?php
session_start();
require __DIR__ . '/includes/db.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM notices WHERE id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    $_SESSION['message'] = "Notice not found.";
    header("Location: manage_notices.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $update = "UPDATE notices SET title=?, content=?, updated_at=NOW() WHERE id=?";
    $stmt = $mysqli->prepare($update);
    $stmt->bind_param("ssi", $title, $content, $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Notice updated successfully!";
        header("Location: manage_notices.php");
        exit();
    } else {
        $message = "Error updating notice: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Notice</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f0f0f0; }
        form { background: #fff; padding: 20px; border-radius: 10px; max-width: 600px; }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; }
        button:hover { background: #218838; }
        .message {
            padding: 12px; margin-bottom: 20px; border-radius: 5px;
            color: white; background-color: #28a745;
        }
        .error { background-color: #dc3545; }
    </style>
</head>
<body>
    <h2>Edit Notice</h2>

    <?php if($message): ?>
        <div class="message error"><?php echo esc($message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo esc($row['title']); ?>" required>

        <label>Content:</label>
        <textarea name="content" rows="5" required><?php echo esc($row['content']); ?></textarea>

        <button type="submit">Update Notice</button>
    </form>
</body>
</html>

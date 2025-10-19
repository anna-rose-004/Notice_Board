<?php
session_start();
require __DIR__ . '/includes/db.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "DELETE FROM notices WHERE id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $_SESSION['message'] = "Notice deleted successfully!";
} else {
    $_SESSION['message'] = "Error deleting record: " . $mysqli->error;
}

header("Location: manage_notices.php");
exit();
?>
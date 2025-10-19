<?php
session_start();
require __DIR__ . '/includes/db.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check for messages from other actions
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Notices</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f8f9fa; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e9ecef; }
        a.btn {
            text-decoration: none; color: white; background: #007bff;
            padding: 6px 10px; border-radius: 5px; margin: 0 2px;
        }
        a.btn:hover { background: #0056b3; }
        .delete-btn { background: #dc3545; }
        .delete-btn:hover { background: #b02a37; }
        .message {
            padding: 12px; margin-bottom: 20px; border-radius: 5px;
            color: white; background-color: #28a745;
        }
        .error { background-color: #dc3545; }
    </style>
</head>
<body>
    <h2>📋 Manage Notices</h2>
    <button onclick="location.href='add_notice.php'" style="margin-bottom: 20px; padding: 10px 15px; background: #2883a7ff; color: white; border: none; border-radius: 5px; cursor: pointer;"> Add New Notice</button>

    <?php if($message): ?>
        <div class="message"><?php echo esc($message); ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Posted On</th>
            <th>Actions</th>
        </tr>

        <?php
        $sql = "SELECT * FROM notices ORDER BY created_at DESC";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".esc($row['id'])."</td>
                        <td>".esc($row['title'])."</td>
                        <td>".esc($row['created_at'])."</td>
                        <td>
                            <a href='edit_notice.php?id=".esc($row['id'])."' class='btn'>Edit</a>
                            <a href='delete_notice.php?id=".esc($row['id'])."' class='btn delete-btn' onclick='return confirm(\"Delete this notice?\");'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo '<tr><td colspan="4">No notices found.</td></tr>';
        }
        ?>
    </table>
</body>
</html>

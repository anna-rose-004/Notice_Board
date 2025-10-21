<<?php
session_start();
require __DIR__ . '/includes/db.php'; 

// TEMPORARY: simulate admin login for testing
$_SESSION['admin_id'] = 1;

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($mysqli, $_POST['title']);
    $content = mysqli_real_escape_string($mysqli, $_POST['content']);
    $posted_by = $_SESSION['admin_id'];

    $sql = "INSERT INTO notices (title, content) VALUES ('$title', '$content')";
    
    if (mysqli_query($mysqli, $sql)) {
        $message = "<div class='success'>Notice added successfully!</div>";
    } else {
        $message = "<div class='error'>Error: " . mysqli_error($mysqli) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Notice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; }
        body { font-family: 'Segoe UI', sans-serif; background:#eef2f7; color:#333; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; border-radius: 12px;
                     box-shadow: 0 8px 20px rgba(0,0,0,0.1); padding: 30px 40px; }
        h2 { text-align:center; color:#007bff; margin-bottom:25px; }
        form label { display:block; margin-top:15px; font-weight:600; color:#555; }
        input[type="text"], textarea {
            width: 100%; padding:12px 15px; margin-top:5px; border:1px solid #ccc; border-radius:8px;
            font-size:14px; transition:border 0.3s;
        }
        input[type="text"]:focus, textarea:focus { border-color:#007bff; outline:none; }
        input[type="submit"] {
            margin-top:25px; width:100%; padding:15px; background-color:#007bff; border:none;
            border-radius:8px; color:#fff; font-size:16px; font-weight:600; cursor:pointer; transition:background 0.3s;
        }
        input[type="submit"]:hover { background-color:#0056b3; }
        .success, .error { text-align:center; margin-bottom:15px; padding:10px; border-radius:8px; font-weight:600; }
        .success { background-color:#d4edda; color:#155724; }
        .error { background-color:#f8d7da; color:#721c24; }
        @media (max-width: 640px) { .container { padding:20px; margin:20px; } input[type="submit"] { padding:12px; font-size:15px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Notice</h2>
        <?php echo $message; ?>
        <form method="POST">
            <label>Title:</label>
            <input type="text" name="title" placeholder="Enter notice title" required>

            <label>Content:</label>
            <textarea name="content" rows="6" placeholder="Enter notice content" required></textarea>

            <input type="submit" name="submit" value="Add Notice">
        </form>
    </div>
</body>
</html>

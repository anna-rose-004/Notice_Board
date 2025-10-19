<?php
session_start();
require __DIR__ . '/includes/db.php'; // defines $mysqli

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Use prepared statement for security
    $stmt = $mysqli->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // If your passwords are hashed in DB
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;

            // Success message
            $message = "<p style='color:green; text-align:center;'>✅ Login Successful! Redirecting...</p>";
            
            // Display message before redirect
            echo $message;

            // Redirect after 2 seconds
            header("refresh:2; url=manage_notices.php");
            exit();
        } else {
            $message = "<p style='color:red; text-align:center;'>❌ Incorrect password!</p>";
        }
    } else {
        $message = "<p style='color:red; text-align:center;'>❌ Username not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Online Notice Board</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #fff;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-container {
    background: #f3f1f1f8;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    width: 350px;
}
h2 { text-align: center; color: #333; }
input[type=text], input[type=password] {
    width: 100%; padding: 10px; margin: 10px 0;
    border: 1px solid #ccc; border-radius: 8px;
}
input[type=submit] {
    width: 100%; background: #007bff; color: white;
    border: none; padding: 10px; border-radius: 8px;
    cursor: pointer;
}
input[type=submit]:hover { background: #0056b3; }
.message { text-align: center; margin-top: 10px; }
</style>
</head>
<body>
<div class="login-container">
    <h2>🔐 Admin Login</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="submit" value="Login">
    </form>
    <div class="message"><?php echo $message; ?></div>
</div>
</body>
</html>

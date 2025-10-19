<?php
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
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $posted_by = $_SESSION['admin_id'];
    $file_path = null;

    // Handle file upload
    if (!empty($_FILES['notice_file']['name'])) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES['notice_file']['name']);
        $target_file = $target_dir . $file_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed = ['pdf','jpg','jpeg','png','docx'];
        $ext = strtolower(pathinfo($_FILES['notice_file']['name'], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)) {
            if(move_uploaded_file($_FILES['notice_file']['tmp_name'], $target_file)) {
                $file_path = $target_file;
            } else {
                $message = "<div class='error'>Failed to upload file.</div>";
            }
        } else {
            $message = "<div class='error'>Invalid file type.</div>";
        }
    }

    if($message === "") {
        $sql = "INSERT INTO notices (title, content, file_path, posted_by) 
                VALUES ('$title', '$content', '$file_path', '$posted_by')";
        if(mysqli_query($conn, $sql)) {
            $message = "<div class='success'>Notice added successfully!</div>";
        } else {
            $message = "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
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
        input[type="text"], textarea, input[type="file"] {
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
        .file-preview { margin-top:10px; font-size:14px; color:#555; font-style:italic; }
        .img-preview { margin-top:10px; max-width:100%; max-height:200px; border-radius:8px; display:none; }
        @media (max-width: 640px) { .container { padding:20px; margin:20px; } input[type="submit"] { padding:12px; font-size:15px; } }
    </style>
    <script>
        function previewFile() {
            const input = document.querySelector('input[type=file]');
            const previewText = document.getElementById('file-preview');
            const imgPreview = document.getElementById('img-preview');

            if(input.files.length > 0) {
                const file = input.files[0];
                previewText.textContent = "Selected file: " + file.name;

                const ext = file.name.split('.').pop().toLowerCase();
                if(['jpg','jpeg','png'].includes(ext)) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imgPreview.src = e.target.result;
                        imgPreview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    imgPreview.style.display = 'none';
                }
            } else {
                previewText.textContent = "";
                imgPreview.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Add New Notice</h2>
        <?php echo $message; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" placeholder="Enter notice title" required>

            <label>Content:</label>
            <textarea name="content" rows="6" placeholder="Enter notice content" required></textarea>

            <label>Attach File (optional):</label>
            <input type="file" name="notice_file" onchange="previewFile()">
            <div class="file-preview" id="file-preview"></div>
            <img id="img-preview" class="img-preview" alt="Image Preview">

            <input type="submit" name="submit" value="Add Notice">
        </form>
    </div>
</body>
</html>



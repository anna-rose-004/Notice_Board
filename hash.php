<?php
// Password you want to hash
$password = 'admin12';

// Generate hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Output
echo "Plain password: $password<br>";
echo "Hashed password: $hashed_password";
?>

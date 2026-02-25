<?php
// Example: generate a hash for "admin123"
$password = "chawogiruAdmin@123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
?>

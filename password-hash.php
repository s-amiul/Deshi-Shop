<?php
include 'config/db.php';

$hash = password_hash("12345", PASSWORD_DEFAULT);

mysqli_query($conn,
  "UPDATE admin SET password='$hash' WHERE username='admin'"
);

echo "Password updated successfully";

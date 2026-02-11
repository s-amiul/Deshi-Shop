<?php
include 'config/db.php';

$name = $_POST['name'];
$rating = $_POST['rating'];
$message = $_POST['message'];

mysqli_query($conn,
  "INSERT INTO reviews (name,message,rating)
   VALUES ('$name','$message','$rating')"
);

header("Location: index.php");

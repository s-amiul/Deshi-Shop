<?php
include 'auth.php';
include '../config/db.php';

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: products.php");

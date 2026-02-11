<?php
include 'auth.php';
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>📊 Admin Dashboard</h3>
<a href="products.php" class="btn btn-warning btn-sm">Manage Products</a>
<a href="add-product.php" class="btn btn-success btn-sm">Add Product</a>
<a href="orders.php" class="btn btn-primary btn-sm">View Orders</a>
<a href="add-slider.php" class="btn btn-success btn-sm">Add slider</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</body>
</html>

<?php
include 'auth.php';
include '../config/db.php';

$id = intval($_GET['id']);
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update'])){
  $name = $_POST['name'];
  $price = $_POST['price'];
  $desc = $_POST['description'];

  mysqli_query($conn,
    "UPDATE products SET name='$name', price='$price', description='$desc' WHERE id=$id"
  );

  header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h4>Edit Product</h4>

<form method="post">
<input type="text" name="name" value="<?php echo $p['name']; ?>" class="form-control mb-2">
<input type="number" name="price" value="<?php echo $p['price']; ?>" class="form-control mb-2">
<textarea name="description" class="form-control mb-2"><?php echo $p['description']; ?></textarea>
<button name="update" class="btn btn-success">Update</button>
</form>
</div>

</body>
</html>

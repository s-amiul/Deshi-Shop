<?php
include 'auth.php';
include '../config/db.php';

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h4>🛠️ Manage Products</h4>

<a href="add-product.php" class="btn btn-success btn-sm mb-3">Add Product</a>

<table class="table table-bordered">
<tr>
  <th>Image</th>
  <th>Name</th>
  <th>Price</th>
  <th>Action</th>
</tr>

<?php while($p = mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><img src="../assets/images/products/<?php echo $p['image']; ?>" width="50"></td>
  <td><?php echo $p['name']; ?></td>
  <td>৳ <?php echo $p['price']; ?></td>
  <td>
    <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
    <a href="delete-product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure?')">Delete</a>
  </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>

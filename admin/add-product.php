<?php
include 'auth.php';
include '../config/db.php';

$cats = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add'])){
  $name = $_POST['name'];
  $price = $_POST['price'];
  $cat = $_POST['category'];
  $stock = $_POST['stock'];

  $img = $_FILES['image']['name'];
  move_uploaded_file($_FILES['image']['tmp_name'],
    "../assets/images/products/".$img);

  mysqli_query($conn,
    "
    INSERT INTO products(name,price,image,category,stock)
    VALUES('$name','$price','$img','$cat','$stock')
    "
  );



  header("Location: products.php");
}
?>




<!DOCTYPE html>
<html>

<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <h4>Add Product</h4>

        <form method="post" enctype="multipart/form-data">
            <select name="category" class="form-control mb-2" required>
                <option value="">-- Select Category --</option>
                <?php while($c = mysqli_fetch_assoc($cats)){ ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo $c['name']; ?>
                </option>
                <?php } ?>
            </select>

            <input type="text" name="name" class="form-control mb-2" placeholder="Product name">
            <input type="number" name="stock" class="form-control mb-2" placeholder="Stock quantity">

            <input type="number" name="price" class="form-control mb-2" placeholder="Price">
            <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

            <input type="file" name="image" class="form-control mb-2">
            <button name="add" class="btn btn-success">Add</button>
        </form>
    </div>

</body>

</html>
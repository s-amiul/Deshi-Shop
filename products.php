<?php
include 'config/db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM products");

?>

<div class="container mt-4">
  <h3 class="mb-4">🧺 All Products</h3>
  <div class="row">

  <?php while($row = mysqli_fetch_assoc($result)) { ?>

    <div class="col-md-3 mb-4">
      <div class="card h-100">
        <img src="assets/images/products/<?php echo $row['image']; ?>" class="card-img-top">
        <div class="card-body">
          <h6><?php echo $row['name']; ?></h6>
          <p>৳ <?php echo $row['price']; ?></p>
          <a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
            View Details
          </a>
        </div>
      </div>
    </div>
  <?php } ?>

  </div>
</div>


<?php include 'includes/footer.php'; ?>

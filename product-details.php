<?php
include 'config/db.php';
include 'includes/header.php';

// Get product first
$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($query);

// Handle review submission
if(isset($_POST['review'])){
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $msg  = mysqli_real_escape_string($conn, $_POST['message']);
  $rate = intval($_POST['rating']);
  $pid  = $product['id'];

  mysqli_query($conn,
    "INSERT INTO reviews(product_id,name,message,rating)
     VALUES('$pid','$name','$msg','$rate')"
  );
}

// Now fetch reviews
$reviews = mysqli_query($conn,
  "SELECT * FROM reviews WHERE product_id=".$product['id']." ORDER BY id DESC"
);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <img src="assets/images/products/<?php echo $product['image']; ?>" class="img-fluid">
        </div>

        <div class="col-md-7">
            <h3><?php echo $product['name']; ?></h3>
            <h5 class="text-success">৳ <?php echo $product['price']; ?></h5>
            <p><?php echo $product['description']; ?></p>

            <div class="row">
                <div class="col">
                    <a href="checkout.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-warning btn-dark w-100 mt-2">
                        Order Online
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <a href="cart.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-warning btn-dark w-100 mt-2">
                        Add to Cart
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <br><br><br>
                    <a href="https://wa.me/8801XXXXXXXXX?text=<?php  
                    echo urlencode('আমি '.$product['name'].' অর্ডার করতে চাই'); 
                    ?>" class="btn btn-outline-success w-50 mt-2">
                        WhatsApp Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-4">Customer Reviews</h5>

<form method="post">
  <input type="text" name="name" class="form-control mb-2" placeholder="Your name" required>
  <textarea name="message" class="form-control mb-2" placeholder="Your review" required></textarea>
  <select name="rating" class="form-control mb-2">
    <option value="5">⭐⭐⭐⭐⭐</option>
    <option value="4">⭐⭐⭐⭐</option>
    <option value="3">⭐⭐⭐</option>
    <option value="2">⭐⭐</option>
    <option value="1">⭐</option>
  </select>
  <button name="review" class="btn btn-success btn-sm">Submit Review</button>
</form>

<?php
while($r = mysqli_fetch_assoc($reviews)){
  echo "<div class='border p-2 mb-2'>";
  echo "<strong>".htmlspecialchars($r['name'])."</strong> ";
  echo str_repeat("⭐", $r['rating']);
  echo "<p>".htmlspecialchars($r['message'])."</p>";
  echo "</div>";
}
?>

<?php include 'includes/footer.php'; ?>
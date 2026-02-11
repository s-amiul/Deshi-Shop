<!-- Enable Session -->
<?php
session_start();
include 'config/db.php';
include 'includes/header.php';

// Add to Cart Logic
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id] += 1;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

// remove item logic
if(isset($_GET['remove'])){
    unset($_SESSION['cart'][$_GET['remove']]);
}

// Fetch Cart Products
$cart = $_SESSION['cart'] ?? [];
?>


<!-- Cart Page UI -->
<div class="container mt-4">
<h3>🛒 Your Cart</h3>

<?php if(empty($cart)){ ?>
    <p>Your cart is empty</p>
<?php } else { ?>

<table class="table">
<tr>
  <th>Product</th>
  <th>Price</th>
  <th>Qty</th>
  <th>Total</th>
  <th>Action</th>
</tr>

<?php
$grandTotal = 0;
foreach($cart as $id => $qty){
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    $total = $row['price'] * $qty;
    $grandTotal += $total;
?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td>৳ <?php echo $row['price']; ?></td>
  <td><?php echo $qty; ?></td>
  <td>৳ <?php echo $total; ?></td>
  <td>
    <a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-danger btn-sm">Remove</a>
  </td>
</tr>
<?php } ?>

<tr>
  <td colspan="3"><strong>Grand Total</strong></td>
  <td><strong>৳ <?php echo $grandTotal; ?></strong></td>
  <td></td>
</tr>
</table>

<a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>

<?php } ?>
</div>





<?php
session_start();
include 'config/db.php';
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    echo "<div class='container mt-4'><p>Cart is empty</p></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container mt-4">
    <h3>📦 Checkout</h3>

    <form method="post">
        <div class="mb-2">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>

        <div class="mb-2">
            <label>Payment Method</label>
            <select name="payment" class="form-control">
                <option>Cash on Delivery</option>
                <option>bKash</option>
                <option>Nagad</option>
            </select>
        </div>

        <button name="place_order" class="btn btn-success">
            Place Order
        </button>
    </form>
</div>

<!-- Save Order Logic -->
<?php
if(isset($_POST['place_order'])){
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);

    $payment = $_POST['payment'];

    $total = 0;
    foreach($cart as $id => $qty){
        $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
        $p = mysqli_fetch_assoc($res);
        $total += $p['price'] * $qty;
    }

    mysqli_query($conn,
      "INSERT INTO orders (customer_name, phone, address, total, payment_method)
       VALUES ('$name','$phone','$address','$total','$payment')"
    );

    $order_id = mysqli_insert_id($conn);

    foreach($cart as $id => $qty){
        $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
        $p = mysqli_fetch_assoc($res);

        mysqli_query($conn,
          "INSERT INTO order_items (order_id, product_name, price, quantity)
           VALUES ('$order_id','{$p['name']}','{$p['price']}','$qty')"
        );
    }

    unset($_SESSION['cart']);
    header("Location: thank-you.php?order=$order_id");
}
?>
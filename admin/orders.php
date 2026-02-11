<?php
include 'auth.php';
include '../config/db.php';

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h4>📦 Orders</h4>

<table class="table">
<tr>
<th>ID</th><th>Name</th><th>Phone</th><th>Total</th><th>Date</th>
</tr>

<?php while($o = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo $o['customer_name']; ?></td>
<td><?php echo $o['phone']; ?></td>
<td>৳ <?php echo $o['total']; ?></td>
<td><?php echo $o['created_at']; ?></td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>

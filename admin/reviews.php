<?php
include 'auth.php';
include '../config/db.php';

$res = mysqli_query($conn,
  "SELECT r.*, p.name AS product
   FROM reviews r
   JOIN products p ON r.product_id=p.id"
);
if(strlen($msg) < 5) return;

?>

<!DOCTYPE html>
<html>
<head>
<title>Reviews</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h4>📝 Reviews</h4>

<table class="table">
<tr>
  <th>Product</th>
  <th>Name</th>
  <th>Review</th>
  <th>Rating</th>
  <th>Action</th>
</tr>

<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
  <td><?php echo $r['product']; ?></td>
  <td><?php echo $r['name']; ?></td>
  <td><?php echo $r['message']; ?></td>
  <td><?php echo $r['rating']; ?>⭐</td>
  <td>
    <a href="delete-review.php?id=<?php echo $r['id']; ?>"
       class="btn btn-danger btn-sm">Delete</a>
  </td>
</tr>
<?php } ?>
</table>

</div>


</body>
</html>

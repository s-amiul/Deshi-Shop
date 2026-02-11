<?php
include 'config/db.php';
$result = mysqli_query($conn, "SELECT * FROM reviews WHERE status=1 ORDER BY id DESC");
?>

<div class="mt-5">
<h4>😊 Customer Reviews</h4>
<div class="row">

<?php while($r = mysqli_fetch_assoc($result)){ ?>
<div class="col-md-4">
  <div class="card p-3 mb-3">
    <strong><?php echo $r['name']; ?></strong><br>
    <small>
      <?php echo str_repeat("⭐", $r['rating']); ?>
    </small>
    <p><?php echo $r['message']; ?></p>
  </div>
</div>
<?php } ?>

</div>
</div>

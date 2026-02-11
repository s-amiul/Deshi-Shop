<?php
include 'auth.php';
include '../config/db.php';

if(isset($_POST['add'])){
  $title = $_POST['title'];
  $sub = $_POST['subtitle'];

  $img = $_FILES['image']['name'];
  move_uploaded_file(
    $_FILES['image']['tmp_name'],
    "../assets/images/sliders/".$img
  );

  mysqli_query($conn,
    "INSERT INTO sliders(title,subtitle,image)
     VALUES('$title','$sub','$img')"
  );

  header("Location: sliders.php");
}
?>


<h4>Add Slider</h4>
<form method="post" enctype="multipart/form-data">
  <input name="title" class="form-control mb-2" placeholder="Title">
  <input name="subtitle" class="form-control mb-2" placeholder="Subtitle">
  <input type="file" name="image" class="form-control mb-2" required>
  <button name="add" class="btn btn-success">Save</button>
</form>

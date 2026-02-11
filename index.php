<?php
include 'config/db.php';
include 'includes/header.php';



$sliders = mysqli_query($conn,
  "SELECT * FROM sliders WHERE active=1");


$result = mysqli_query($conn, "SELECT * FROM products");
?>

<div id="homeSlider" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">

    <?php $i=0; while($s=mysqli_fetch_assoc($sliders)){ ?>
    <div class="carousel-item <?php if($i==0) echo 'active'; ?>">
      <img src="assets/images/sliders/<?php echo $s['image']; ?>"
           class="d-block w-100"
           style="height:500px;object-fit:cover;">

      <div class="carousel-caption bg-dark bg-opacity-50 rounded">
        <h3><?php echo $s['title']; ?></h3>
        <p><?php echo $s['subtitle']; ?></p>
      </div>
    </div>
    <?php $i++; } ?>

  </div>

  <button class="carousel-control-prev" type="button"
          data-bs-target="#homeSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button"
          data-bs-target="#homeSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>


<div class="container mt-4">
  <div class="text-center mb-4">
    <h1>খাঁটি দেশি মসলা</h1>
    <p>গ্রাম থেকে সরাসরি আপনার ঘরে</p>
  </div>
<h2 class="mb-4 text-center">🧺 All Products</h2>
<?php
$cats = mysqli_query($conn, "SELECT * FROM categories"); ?>
<div class="d-flex flex-wrap mb-4 justify-content-center bg-dark rounded">
  <?php while($c = mysqli_fetch_assoc($cats)){ ?>
    <a href="index.php?cat=<?php echo $c['id']; ?>"
       class="btn btn-outline-success btn-light btn-lg me-3 my-2">
      <?php echo $c['name']; ?> 🧺
    </a>
  <?php } ?>
</div>


  <div class="row">

  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card h-100">
        <a href="product-details.php?id=<?php echo $row['id']; ?>" >
            <img src="assets/images/products/<?php echo $row['image']; ?>" class="card-img-top">
        </a>
        
        <div class="card-body">
          
          <a href="product-details.php?id=<?php echo $row['id']; ?>" class="text-black text-decoration-none" >
            <h6><?php echo $row['name']; ?></h6>
        </a>
          <p>৳ <?php echo $row['price']; ?></p>
          <a href="cart.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-md">
            Quick Add
          </a>
        </div>
      </div>
    </div>
  <?php } ?>

  </div>
</div>

<?php include 'includes/footer.php'; ?>

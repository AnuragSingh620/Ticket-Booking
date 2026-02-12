<?php
session_start();

// 🔒 Protect dashboard
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Movie Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#111;
    color:#fff;
}
.movie-card img{
    height:260px;
    object-fit:cover;
}
.movie-card{
    transition:.3s;
}
.movie-card:hover{
    transform:scale(1.05);
}
</style>
</head>

<body>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-dark bg-black navbar-expand-lg px-3">
  <a class="navbar-brand fw-bold text-warning" href="#">🎬 MovieBook</a>

  <form class="d-flex mx-auto" style="width:40%">
    <input class="form-control me-2" placeholder="Search movie...">
    <button class="btn btn-warning"><i class="bi bi-search"></i></button>
  </form>

  <!-- 👤 USER INFO -->
  <div class="d-flex align-items-center text-white">
    <i class="bi bi-person-circle fs-4 me-2"></i>
    <span class="me-3">
      <?php echo $_SESSION['email']; ?>
    </span>
    <a href="index.php" class="btn btn-outline-warning btn-sm">Logout</a>
  </div>
</nav>

<!-- ===== Tabs ===== -->
<div class="container mt-4">

<ul class="nav nav-pills mb-4">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#now">
      Now Showing
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#upcoming">
      Upcoming
    </button>
  </li>
</ul>

<div class="tab-content">

<!-- ===== Now Showing ===== -->
<div class="tab-pane fade show active" id="now">
  <div class="row g-4">

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://stat5.bollywoodhungama.in/wp-content/uploads/2025/06/Dhurandar.jpg" class="card-img-top">
        <div class="card-body">
          <h6>DHURANDHAR</h6>
          <a href="show_times.php" class="btn btn-warning btn-sm w-100">Book Now</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSs1zM5XhmxvegeFAtqh5FuZ9Pce_B4YNANQQ&s" class="card-img-top">
        <div class="card-body">
          <h6>BORDER 2</h6>
          <a href="show_times2.php" class="btn btn-warning btn-sm w-100">Book Now</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://m.media-amazon.com/images/M/MV5BZWFlOWQ1OTctYjQ5NC00NDQ2LWFmNmQtMDNlOWFjNzExY2VkXkEyXkFqcGc@._V1_.jpg" class="card-img-top">
        <div class="card-body">
          <h6>TU MERI MAIN TERA</h6>
          <a href="show_times4.php" class="btn btn-warning btn-sm w-100">Book Now</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://upload.wikimedia.org/wikipedia/en/8/83/Vadh_2_poster.jpeg" class="card-img-top">
        <div class="card-body">
          <h6>VADH 2</h6>
          <a href="show_times3.php" class="btn btn-warning btn-sm w-100">Book Now</a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ===== Upcoming ===== -->
<div class="tab-pane fade" id="upcoming">
  <div class="row g-4">

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROi3yyl-YTTymNeaGcOD5C09b9srajsg0gMg&s" class="card-img-top">
        <div class="card-body">
          <h6>DHURANDHAR THE REVENGE</h6>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card bg-black text-light">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTT64fMkfV1UikyJafX3xAHwm0Xg_nMKUMdxw&s" class="card-img-top">
        <div class="card-body">
          <h6>BATTLE OF GALWAN</h6>
        </div>
      </div>
    </div>

  </div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

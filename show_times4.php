<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Show Times</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Animate.css -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
    color:#fff;
}

.movie-banner{
    background: rgba(0,0,0,.7);
    border-radius:15px;
}

.show-card{
    border-radius:15px;
    transition:.3s;
}

.show-card:hover{
    transform: translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,.4);
}

.time-btn{
    border-radius:20px;
    margin:5px;
}
</style>
</head>

<body>

<!-- ===== Back to Dashboard Button ===== -->
<div class="container pt-3">
  <a href="dashboard.php" class="btn btn-outline-warning">
    <i class="bi bi-arrow-left"></i> Back to Dashboard
  </a>
</div>

<div class="container py-4">

  <!-- Movie Info -->
  <div class="movie-banner p-4 mb-4 animate__animated animate__fadeInDown">
    <div class="row align-items-center">
      <div class="col-md-3 text-center">
        <img src="https://m.media-amazon.com/images/M/MV5BZWFlOWQ1OTctYjQ5NC00NDQ2LWFmNmQtMDNlOWFjNzExY2VkXkEyXkFqcGc@._V1_.jpg"
             class="img-fluid rounded" alt="Movie">
      </div>
      <div class="col-md-9">
        <h3 class="fw-bold">TU MERI MAIN TERA</h3>
        <p class="mb-1">
          <i class="bi bi-star-fill text-warning"></i> 8.8/10
        </p>
        <p class="mb-1">Action | Romantic - Comedy | 2h 48m</p>
        <span class="badge bg-warning text-dark">UA</span>
      </div>
    </div>
  </div>

  <!-- Show Times -->
  <div class="row g-4">

    <!-- PVR -->
    <div class="col-md-6 animate__animated animate__fadeInUp">
      <div class="card show-card shadow bg-dark text-light p-3">
        <h5><i class="bi bi-building"></i> PVR Cinemas</h5>
        <p class="text-secondary mb-2">IMAX • Dolby Atmos</p>

        <div>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">10:00 AM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">1:30 PM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">5:00 PM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">9:00 PM</a>
        </div>
      </div>
    </div>

    <!-- INOX -->
    <div class="col-md-6 animate__animated animate__fadeInUp">
      <div class="card show-card shadow bg-dark text-light p-3">
        <h5><i class="bi bi-building"></i> INOX Cinemas</h5>
        <p class="text-secondary mb-2">4K • Recliner</p>

        <div>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">9:45 AM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">12:30 PM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">4:15 PM</a>
          <a href="seat_booking.php" class="btn btn-outline-warning time-btn">8:45 PM</a>
        </div>
      </div>
    </div>

  </div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Movie Booking</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Animate.css -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

<style>
/* ===== NETFLIX STYLE WALLPAPER ===== */
.netflix-wallpaper{
  position:fixed;
  inset:0;
  background:
    linear-gradient(to bottom, rgba(0,0,0,.85), rgba(0,0,0,.6)),
    url("https://e0.pxfuel.com/wallpapers/22/502/desktop-wallpaper-bollywood-movie-suggestions-asian-bollywood-movie-collage-thumbnail.jpg");
  background-size:cover;
  background-position:center;
  transform:scale(1.05);
  filter:brightness(.9);
  z-index:-2;
}

.overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.55);
  z-index:-1;
}

/* ===== Navbar ===== */
.navbar{
  backdrop-filter: blur(10px);
}

/* ===== Hero ===== */
.hero{
  min-height:80vh;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
}

.hero h1{
  font-size:3rem;
}

/* ===== Welcome Text ===== */
.welcome-text{
  font-size:2.5rem;
  font-weight:bold;
  color:#ffc107;
  text-shadow:0 0 25px rgba(255,193,7,.6);
  margin-top:20px;
}

/* ===== Movie Cards ===== */
.movie-card{
  background:rgba(255,255,255,.1);
  backdrop-filter:blur(10px);
  border-radius:20px;
  overflow:hidden;
  transition:.4s;
  transform-style:preserve-3d;
}

.movie-card:hover{
  transform:rotateY(10deg) rotateX(5deg) scale(1.05);
  box-shadow:0 30px 60px rgba(0,0,0,.6);
}

.movie-card img{
  height:320px;
  object-fit:cover;
}

/* ===== Footer ===== */
footer{
  background:rgba(0,0,0,.75);
  backdrop-filter:blur(10px);
  border-top:1px solid rgba(255,255,255,.1);
}
</style>
</head>

<body class="text-light">

<!-- Netflix Wallpaper -->
<div class="netflix-wallpaper"></div>
<div class="overlay"></div>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-dark bg-transparent px-4">
  <span class="navbar-brand fw-bold fs-4 text-danger">🎬 MovieBook</span>
  <a href="login.php" class="btn btn-outline-light">Sign In</a>
</nav>

<!-- ===== Hero Section ===== -->
<div class="hero">
  <div class="animate__animated animate__fadeInUp">
    <h1 class="fw-bold">Book Movie Tickets Online</h1>
    <p class="text-secondary fs-5">
      Bollywood • Hollywood • South • Best Cinematic
    </p>
    <div class="welcome-text animate__animated animate__pulse animate__infinite">
      Welcome 🎉
    </div>
  </div>
</div>

<!-- ===== Movies Section ===== -->
<div class="container pb-5">
  <h2 class="text-center fw-bold mb-4">🔥 Trending Now</h2>

  <div class="row g-4">

    <div class="col-md-3">
      <div class="movie-card animate__animated animate__fadeInUp">
        <img src="https://stat5.bollywoodhungama.in/wp-content/uploads/2025/06/Dhurandar.jpg" class="w-100">
        <div class="p-3 text-center"><h6>Dhurandhar</h6></div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="movie-card animate__animated animate__fadeInUp">
        <img src="https://upload.wikimedia.org/wikipedia/en/8/83/Vadh_2_poster.jpeg" class="w-100">
        <div class="p-3 text-center"><h6>Vadh 2</h6></div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="movie-card animate__animated animate__fadeInUp">
        <img src="https://m.media-amazon.com/images/M/MV5BZWFlOWQ1OTctYjQ5NC00NDQ2LWFmNmQtMDNlOWFjNzExY2VkXkEyXkFqcGc@._V1_.jpg" class="w-100">
        <div class="p-3 text-center"><h6>Tu Meri Main Tera</h6></div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="movie-card animate__animated animate__fadeInUp">
        <img src="https://upload.wikimedia.org/wikipedia/en/d/df/Fighter_film_teaser.jpg" class="w-100">
        <div class="p-3 text-center"><h6>Fighter</h6></div>
      </div>
    </div>

  </div>
</div>

<!-- ===== Footer ===== -->
<footer class="text-center py-4">
  <h5 class="text-danger mb-2">🎥 Available Cinema Halls</h5>
  <p class="mb-1">
    PVR Cinemas • INOX • Cinepolis • Carnival Cinemas
  </p>
  <p class="mb-1">
    Wave Cinemas • Miraj Cinemas • City Pride • Raj Mandir
  </p>
  <p class="text-secondary mb-0">
    © 2026 MovieBook | Netflix-Inspired UI
  </p>
</footer>

</body>
</html>

<?php
session_start();
include("db.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Movie Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  margin:0;
  height:100vh;
  background:url("https://images.unsplash.com/photo-1524985069026-dd778a71c7b4")
             no-repeat center/cover;
  display:flex;
  justify-content:center;
  align-items:center;
}
.overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.65);
}
.login-card{
  width:360px;
  background:rgba(255,255,255,0.12);
  backdrop-filter:blur(12px);
  border-radius:15px;
  padding:25px;
  color:white;
  z-index:2;
}
.form-control{
  background:rgba(255,255,255,0.2);
  border:none;
  color:white;
}
.form-control::placeholder{color:#ddd;}
.form-control:focus{
  box-shadow:none;
  background:rgba(255,255,255,0.3);
}
.btn-movie{
  background:linear-gradient(45deg,#ff9800,#ff5722);
  border:none;
  font-weight:bold;
}
.btn-movie:hover{transform:scale(1.05);}
</style>
</head>

<body>

<div class="overlay"></div>

<div class="login-card shadow-lg text-center">
  <h4 class="mb-3">🎬 Movie Login</h4>

  <form method="post">
    <input type="email" name="email"
           class="form-control mb-3"
           placeholder="Email" required>

    <input type="password" name="password"
           class="form-control mb-3"
           placeholder="Password" required>

    <button type="submit"
            name="login"
            class="btn btn-movie w-100">
      Login
    </button>
  </form>

  <p class="mt-3">
    New user?
    <a href="register.php" class="text-warning">Register</a>
  </p>
</div>

</body>
</html>

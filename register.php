<?php
include("db.php");
// register.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Movie Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ===== Background ===== */
body{
    margin:0;
    height:100vh;
    background:url("https://images.unsplash.com/photo-1489599849927-2ee91cede3ba")
               no-repeat center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:0.5s;
}

/* Overlay */
.overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.65);
}

/* ===== Card ===== */
.register-card{
    width:420px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(14px);
    border-radius:18px;
    padding:25px;
    color:#fff;
    z-index:2;
    animation:fadeUp 1s ease;
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

/* Inputs */
.form-control{
    height:48px;
    border:none;
    background:rgba(255,255,255,0.25);
    color:white;
}

.form-control::placeholder{color:#ddd;}
.form-control:focus{box-shadow:none;background:rgba(255,255,255,0.35);}

.input-group-text{
    background:rgba(255,255,255,0.35);
    border:none;
}

/* Button */
.btn-register{
    height:48px;
    background:linear-gradient(45deg,#ff9800,#ff5722);
    border:none;
    font-weight:bold;
    transition:.3s;
}

.btn-register:hover{
    transform:scale(1.05);
    box-shadow:0 8px 25px rgba(255,152,0,.5);
}

/* Theme Button */
.theme-btn{
    position:absolute;
    top:20px;
    right:20px;
    z-index:3;
}
</style>
</head>

<body>

<div class="overlay"></div>

<button class="btn btn-light theme-btn" onclick="toggleTheme()">🌙 Theme</button>

<div class="register-card shadow-lg text-center">

  <i class="bi bi-camera-reels-fill text-warning fs-1"></i>
  <h4 class="fw-bold mt-2">Create Account</h4>
  <p class="small text-light mb-3">Fast movie ticket booking 🎟️</p>

  <form method="post">
    <div class="input-group mb-3">
      <span class="input-group-text"><i class="bi bi-person"></i></span>
      <input class="form-control" name="name" id="name" placeholder="Full Name">
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
      <input class="form-control" name="email" id="email" placeholder="Email Address">
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="bi bi-phone"></i></span>
      <input class="form-control" name="mobile" id="mobile" placeholder="Mobile Number">
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="bi bi-lock"></i></span>
      <input type="password" name="password" id="password" class="form-control" placeholder="Password">
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
      <input type="password" name="cpassword" id="cpassword" class="form-control" placeholder="Confirm Password">
    </div>

    <button class="btn btn-register w-100" name="register">Register</button>
  </form>

  <p class="mt-3 small">
    Already have an account?
    <a href="login.php" class="text-warning fw-semibold text-decoration-none">Login</a>
  </p>

</div>

<script>
let dark = true;
function toggleTheme(){
    if(dark){
        document.body.style.background =
        "url('https://images.unsplash.com/photo-1517602302552-471fe67acf66') center/cover";
        document.querySelector('.overlay').style.background="rgba(255,255,255,0.6)";
        document.querySelector('.register-card').style.color="black";
    }else{
        document.body.style.background =
        "url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba') center/cover";
        document.querySelector('.overlay').style.background="rgba(0,0,0,0.65)";
        document.querySelector('.register-card').style.color="white";
    }
    dark = !dark;
}
</script>

<?php

if(isset($_POST['register'])){
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $pass   = mysqli_real_escape_string($conn, $_POST['password']);
    $cpass  = mysqli_real_escape_string($conn, $_POST['cpassword']);

    if($pass != $cpass){
        echo "<script>alert('Password not matched');</script>";
        exit;
    }

    $sql = "INSERT INTO users (name, email, mobile, password, cpassword)
            VALUES ('$name', '$email', '$mobile', '$pass', '$cpass')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Registration Successful');
                window.location='login.php';
              </script>";
    }else{
        echo "<script>
                alert('Error: Email already exists');
              </script>";
    }
}
?>


</body>
</html>


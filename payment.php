<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex justify-content-center align-items-center" style="height:100vh">

<div class="card p-4 text-center">
  <h4>💳 Payment Page</h4>
  <p>Booking successful!</p>
  <a href="dashboard.php" class="btn btn-success">Back to Dashboard</a>
</div>

</body>
</html>

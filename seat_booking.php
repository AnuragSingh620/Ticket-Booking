<?php
session_start();
include("db.php");

// 🔒 Login check
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

// Booking submit
if(isset($_POST['book'])){
    $email = $_SESSION['email'];
    $movie = $_POST['movie'];
    $seats = $_POST['seats'];

    if($movie != "" && $seats != ""){
        $movie = mysqli_real_escape_string($conn, $movie);
        $seats = mysqli_real_escape_string($conn, $seats);

        // 🎫 Ticket number
        $ticket_no = "TKT".time().rand(10,99);

        // 💺 Seat count
        $seatArray = explode(",", $seats);
        $seatCount = count($seatArray);

        // 💰 Amount
        $pricePerSeat = 150;
        $amount = $seatCount * $pricePerSeat;

        // 📅 Booking date
        $booking_date = date("Y-m-d H:i:s");

        // ✅ Status
        $status = "Booked";

        $sql = "INSERT INTO bookes
                (ticket_no, email, movie_name, seats, amount, booking_date, status)
                VALUES
                ('$ticket_no', '$email', '$movie', '$seats', '$amount', '$booking_date', '$status')";

        if(mysqli_query($conn, $sql)){
            $_SESSION['ticket_no'] = $ticket_no;
            header("Location: ticket.php");
            exit;
        }else{
            $error = "Booking failed!";
        }
    }else{
        $error = "Please select movie and seats";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Seat Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#111;
    color:#fff;
}
.box{
    max-width:400px;
    margin:auto;
}
.top-btn{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}
.theme-btn{
    background:linear-gradient(45deg,#ff512f,#dd2476);
    border:none;
    color:#fff;
    padding:6px 12px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}
.theme-btn:hover{
    transform:scale(1.05);
    color:#fff;
}
</style>
</head>

<body>

<div class="container mt-5">

<!-- 🔘 Top Buttons -->
<div class="box top-btn">
    <a href="dashboard.php" class="theme-btn">⬅ Dashboard</a>
    <a href="index.php" class="theme-btn">🔓 Logout</a>
</div>

<div class="card box bg-white p-4 shadow">

<h4 class="text-center mb-3">🎟 Movie Seat Booking</h4>

<?php if(isset($error)){ ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<!-- 🎬 Movie -->
<label class="form-label">Select Movie</label>
<select name="movie" class="form-select mb-3" required>
    <option value="">-- Select Movie --</option>
    <option>DHURANDHAR</option>
    <option>BORDER 2</option>
    <option>TU MERI MAIN TERA</option>
    <option>VADH 2</option>
</select>

<!-- 💺 Seats -->
<label class="form-label">Choose Seats</label>
<select id="seatSelect" class="form-select" multiple>
<?php
for($i=1;$i<=100;$i++){
    echo "<option value='A$i'>A$i</option>";
}
?>
</select>

<small class="text-secondary">
Hold <b>Ctrl</b> (Windows) or <b>Cmd</b> (Mac) to select multiple seats
</small>

<!-- Selected Seats -->
<div class="mt-3">
  <label class="form-label">Selected Seats</label>
  <input type="text" name="seats" id="selectedSeats"
         class="form-control" readonly>
</div>

<!-- 💰 Amount -->
<div class="mt-3">
  <label class="form-label">Total Amount (₹150 per seat)</label>
  <input type="text" id="amount"
         class="form-control" readonly>
</div>

<button type="submit" name="book"
        class="btn btn-warning w-100 mt-4">
Confirm Booking
</button>

</form>

</div>
</div>

<script>
const seatSelect = document.getElementById("seatSelect");
const selectedSeatsInput = document.getElementById("selectedSeats");
const amountInput = document.getElementById("amount");

const pricePerSeat = 150;

seatSelect.addEventListener("change", () => {
  const selected = Array.from(seatSelect.selectedOptions)
                        .map(option => option.value);

  selectedSeatsInput.value = selected.join(", ");
  amountInput.value = "₹ " + (selected.length * pricePerSeat);
});
</script>

</body>
</html>

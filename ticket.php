<?php
session_start();
include("db.php");

// 🔒 Check ticket session
if(!isset($_SESSION['ticket_no'])){
    header("Location: seat_booking.php");
    exit;
}

$ticket_no = $_SESSION['ticket_no'];

// Fetch ticket details
$sql = "SELECT * FROM bookes WHERE ticket_no='$ticket_no'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    echo "Ticket not found!";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Movie Ticket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    font-family: 'Segoe UI', sans-serif;
}

.ticket{
    width:380px;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    animation: fadeIn 1s ease-in-out;
}

.ticket-header{
    background:linear-gradient(45deg,#ff512f,#dd2476);
    color:#fff;
    padding:15px;
    text-align:center;
}

.ticket-body{
    padding:20px;
}

.ticket-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.label{
    color:#777;
    font-size:14px;
}

.value{
    font-weight:600;
}

.seats{
    background:#f1f1f1;
    padding:8px;
    border-radius:8px;
    text-align:center;
    font-weight:bold;
}

.ticket-footer{
    border-top:2px dashed #ccc;
    padding:15px;
    text-align:center;
}

.print-btn{
    background:linear-gradient(45deg,#11998e,#38ef7d);
    border:none;
    color:#fff;
    padding:10px;
    width:100%;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
    margin-bottom:8px;
}

.print-btn:hover{
    transform:scale(1.03);
}

.logout-btn{
    display:block;
    text-align:center;
    padding:10px;
    background:linear-gradient(45deg,#ff416c,#ff4b2b);
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.logout-btn:hover{
    transform:scale(1.03);
    color:#fff;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="ticket shadow-lg">

    <div class="ticket-header">
        <h4>🎬 CINEMA TICKET</h4>
        <small><?php echo strtoupper($row['movie_name']); ?></small>
    </div>

    <div class="ticket-body">

        <div class="ticket-row">
            <span class="label">Ticket No</span>
            <span class="value"><?php echo $row['ticket_no']; ?></span>
        </div>

        <div class="ticket-row">
            <span class="label">Date</span>
            <span class="value">
                <?php echo date("d M Y, h:i A", strtotime($row['booking_date'])); ?>
            </span>
        </div>

        <div class="ticket-row">
            <span class="label">Amount</span>
            <span class="value text-success">₹<?php echo $row['amount']; ?></span>
        </div>

        <div class="mt-3">
            <div class="label mb-1">Seats</div>
            <div class="seats"><?php echo $row['seats']; ?></div>
        </div>

    </div>

    <div class="ticket-footer">
        <p class="mb-2"><b>Status:</b> <?php echo $row['status']; ?></p>

        <button onclick="window.print()" class="print-btn">
            🎟 Download / Print Ticket
        </button>

        <a href="index.php" class="logout-btn">
            🔓 Logout
        </a>
    </div>

</div>

</body>
</html>

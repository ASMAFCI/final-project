<?php
session_start();
include "db.php";

// Search
if(isset($_GET['from']) && isset($_GET['to']) && isset($_GET['date'])){

    $from = trim($_GET['from']);
    $to = trim($_GET['to']);
    $date = $_GET['date'];

    $sql = "SELECT * FROM trips
            WHERE trip_name LIKE '%$from%'
            AND destination='$to'
            AND date='$date'";

}else{

    $sql = "SELECT * FROM trips";

}

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Available Trips</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold text-primary">
    <i class="bi bi-bus-front-fill"></i>
    Available Trips
</h2>

<a href="index2.php" class="btn btn-secondary">
    <i class="bi bi-house-fill"></i>
    Home
</a>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover table-bordered align-middle">

<thead class="table-primary">

<tr>
<th>Trip</th>
<th>Destination</th>
<th>Date</th>
<th>Price</th>
<th>Seats</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['trip_name']; ?></td>

<td><?php echo $row['destination']; ?></td>

<td><?php echo $row['date']; ?></td>

<td>
    <?php echo $row['price']; ?> EGP
</td>

<td>
    <?php echo $row['seats']; ?>
</td>

<td>

<?php

// User
if(isset($_SESSION['id']) && (!isset($_SESSION['admin']) || $_SESSION['admin']==false)){

$user_id=$_SESSION['id'];
$trip_name=$row['trip_name'];

$check="SELECT * FROM bookings
WHERE user_id='$user_id'
AND trip_name='$trip_name'";

$booked=mysqli_query($conn,$check);

if(mysqli_num_rows($booked)>0){
?>

<button class="btn btn-success btn-sm" disabled>
    <i class="bi bi-check-circle-fill"></i>
    Booked
</button>

<?php
}else{
?>

<a href="booking.php?trip=<?php echo urlencode($row['trip_name']); ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-ticket-fill"></i>

Book

</a>

<?php
}

// Admin
}elseif(isset($_SESSION['admin']) && $_SESSION['admin']==true){
?>

<a href="admin.php" class="btn btn-warning btn-sm">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<?php
}else{
?>

<a href="login.php" class="btn btn-outline-primary btn-sm">

<i class="bi bi-box-arrow-in-right"></i>

Login

</a>

<?php
}
?>

</td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="6" class="text-center text-muted py-4">

<i class="bi bi-search"></i>

No trips found.

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
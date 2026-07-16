<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

// السماح للأدمن فقط
if(!isset($_SESSION['admin']) || $_SESSION['admin'] != true){
    header("Location: index2.php");
    exit();
}

include "db.php";

$trip_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM trips"));
$booking_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM bookings"));

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center mb-4">Admin Dashboard</h2>

<div class="row">

<div class="col-md-6">
<div class="card shadow text-center">
<div class="card-body">

<h5>Total Trips</h5>
<h2><?php echo $trip_count; ?></h2>

</div>
</div>
</div>

<div class="col-md-6">
<div class="card shadow text-center">
<div class="card-body">

<h5>Total Bookings</h5>
<h2><?php echo $booking_count; ?></h2>

</div>
</div>
</div>

</div>

<div class="mt-4 mb-4">

<a href="add_trip.php" class="btn btn-success">
Add New Trip
</a>

<a href="index2.php" class="btn btn-secondary">
Home
</a>

</div>

<h4>Trips Management</h4>

<table class="table table-bordered table-striped">

<tr>
<th>ID</th>
<th>Trip</th>
<th>Destination</th>
<th>Date</th>
<th>Price</th>
<th>Seats</th>
<th>Action</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM trips");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['trip_name']; ?></td>
<td><?php echo $row['destination']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['price']; ?> EGP</td>
<td><?php echo $row['seats']; ?></td>

<td>

<a href="edit_trip.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_trip.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this trip?')">
Delete
</a>

</td>

</tr>

<?php
}
?>

</table>


</div>

</body>
</html>
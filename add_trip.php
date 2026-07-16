<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['admin']) || $_SESSION['admin'] != true){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Trip</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Add New Trip</h2>

<form action="insert_trip.php" method="post">

<label>Trip Name</label><br>
<input type="text" name="trip_name" required><br><br>

<label>Destination</label><br>
<input type="text" name="destination" required><br><br>

<label>Date</label><br>
<input type="date" name="date" required><br><br>

<label>Price</label><br>
<input type="number" name="price" min="1" required><br><br>

<label>Seats</label><br>
<input type="number" name="seats" min="1" required><br><br>

<button type="submit">Save Trip</button>

<a href="admin.php">
    <button type="button">Back</button>
</a>

</form>

</body>
</html>
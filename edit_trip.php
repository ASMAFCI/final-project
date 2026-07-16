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

include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM trips WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Trip</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Edit Trip</h2>

<form action="update_trip.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Trip Name</label><br>
<input type="text" name="trip_name" value="<?php echo $row['trip_name']; ?>" required><br><br>

<label>Destination</label><br>
<input type="text" name="destination" value="<?php echo $row['destination']; ?>" required><br><br>

<label>Date</label><br>
<input type="date" name="date" value="<?php echo $row['date']; ?>" required><br><br>

<label>Price</label><br>
<input type="number" name="price" value="<?php echo $row['price']; ?>" min="1" required><br><br>

<label>Seats</label><br>
<input type="number" name="seats" value="<?php echo $row['seats']; ?>" min="1" required><br><br>

<button type="submit">Update Trip</button>

<a href="admin.php">
    <button type="button">Back</button>
</a>

</form>

</body>
</html>
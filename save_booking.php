<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION['id'];

$full_name = $_SESSION['name'];
$phone = $_POST['phone'];
$trip_name = $_POST['trip_name'];
$seats = $_POST['seats'];
$getTrip = "SELECT seats FROM trips WHERE trip_name='$trip_name'";
$tripResult = mysqli_query($conn, $getTrip);
$trip = mysqli_fetch_assoc($tripResult);

$availableSeats = $trip['seats'];

if($seats > $availableSeats){
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>No Seats Available</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-5 text-center" style="max-width:500px; width:100%;">

<i class="bi bi-x-circle-fill text-danger" style="font-size:70px;"></i>

<h2 class="mt-3 text-danger">
Not Enough Seats
</h2>

<p class="text-muted">
Sorry! There are not enough seats available for this trip.
</p>

<div class="d-grid gap-2 mt-4">

<a href="trips.php" class="btn btn-primary">
<i class="bi bi-arrow-left"></i>
Back to Trips
</a>

<a href="my_booking.php" class="btn btn-outline-secondary">
<i class="bi bi-calendar-check"></i>
My Bookings
</a>

</div>

</div>

</div>

</body>
</html>

<?php
exit();
}

$check = "SELECT * FROM bookings
          WHERE user_id='$user_id'
          AND trip_name='$trip_name'";

$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Already Booked</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-5 text-center" style="max-width:500px; width:100%;">

<i class="bi bi-exclamation-triangle-fill text-warning" style="font-size:70px;"></i>

<h2 class="mt-3 text-warning">
Already Booked
</h2>

<p class="text-muted">
You have already booked this trip.
</p>

<div class="d-grid gap-2 mt-4">

<a href="my_booking.php" class="btn btn-primary">
<i class="bi bi-calendar-check"></i>
My Bookings
</a>

<a href="trips.php" class="btn btn-outline-secondary">
<i class="bi bi-arrow-left"></i>
Back to Trips
</a>

</div>

</div>

</div>

</body>
</html>

<?php
exit();
}

$sql = "INSERT INTO bookings(user_id,full_name,phone,trip_name,seats)
VALUES('$user_id','$full_name','$phone','$trip_name','$seats')";

if(mysqli_query($conn,$sql)){
     $newSeats = $availableSeats - $seats;

    $updateTrip = "UPDATE trips
                   SET seats='$newSeats'
                   WHERE trip_name='$trip_name'";

    mysqli_query($conn,$updateTrip);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-5 text-center" style="max-width:500px; width:100%;">

<i class="bi bi-check-circle-fill text-success" style="font-size:70px;"></i>

<h2 class="mt-3 text-success">
Booking Successful!
</h2>

<p class="text-muted">
Your trip has been booked successfully.
</p>

<div class="d-grid gap-2 mt-4">

<a href="my_booking.php" class="btn btn-primary">
<i class="bi bi-calendar-check"></i>
My Bookings
</a>

<a href="trips.php" class="btn btn-outline-secondary">
<i class="bi bi-arrow-left"></i>
Back to Trips
</a>

</div>

</div>

</div>

</body>
</html>

<?php
}
else{
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Error</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-5 text-center" style="max-width:500px; width:100%;">

<i class="bi bi-x-circle-fill text-danger" style="font-size:70px;"></i>

<h2 class="mt-3 text-danger">
Booking Failed
</h2>

<p class="text-muted">
<?php echo mysqli_error($conn); ?>
</p>

<div class="d-grid gap-2 mt-4">

<a href="trips.php" class="btn btn-primary">
Back to Trips
</a>

</div>

</div>

</div>

</body>
</html>

<?php
}
?>
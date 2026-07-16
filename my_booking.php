<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

include("db.php");
$user_id = $_SESSION['id'];

$sql = "SELECT * FROM bookings WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">

        <span class="navbar-brand">
            <i class="bi bi-car-front-fill"></i>
            Car Booking
        </span>

        <div>
            <span class="text-white me-3">
                Welcome,
                <?php echo $_SESSION['name']; ?>
            </span>

            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-calendar-check"></i>
                My Bookings
            </h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Trip</th>
                        <th>Seats</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

<?php
if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['trip_name']; ?></td>
    <td><?php echo $row['seats']; ?></td>
    <td>
    <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure you want to cancel this booking?');">
        Cancel Booking
    </a>
</td>
</tr>

<?php
    }
}
else
{
?>

<tr>
    <td colspan="6" class="text-center text-muted">
        No bookings found.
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
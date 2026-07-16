<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transportation Booking System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style2.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-primary" href="index2.php">

            <i class="fa-solid fa-bus-simple me-2"></i>

            Transportation Booking

        </a>

        <!-- Mobile Button -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbar"
                aria-controls="navbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">

                    <a class="nav-link active" href="index2.php">

                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="about.php">

                        About

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="contact.php">

                        Contact

                    </a>

                </li>

            </ul>

            <!-- Right Buttons -->
<div class="d-flex">

<?php
if(isset($_SESSION['id'])){
?>

    <span class="me-3 mt-2">
        Welcome, <?php echo $_SESSION['name']; ?>
    </span>


    <?php
if(isset($_SESSION['admin']) && $_SESSION['admin'] == true){
?>

    <a href="admin.php" class="btn btn-warning me-2">
        Admin Dashboard
    </a>

<?php
}else{
?>

    <a href="my_booking.php" class="btn btn-info me-2">
        My Bookings
    </a>

<?php
}
?>

<a href="logout.php" class="btn btn-danger">
    Logout
</a>


<?php
}else{
?>

    <a href="login.php" class="btn btn-outline-primary me-2">
        Login
    </a>

    <a href="register.php" class="btn btn-primary">
        Register
    </a>

<?php
}
?>

</div>

        </div>

    </div>

</nav>

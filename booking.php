<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['trip'])){
    header("Location: trips.php");
    exit();
}

$trip_name = $_GET['trip'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Booking - Book Trip</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-primary bg-gradient">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <i class="bi bi-car-front-fill text-primary" style="font-size:65px;"></i>

                        <h2 class="fw-bold mt-3">Book Your Trip</h2>

                        <p class="text-muted">
                            Fill in the details to confirm your booking.
                        </p>
                    </div>

                    <form action="save_booking.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $_SESSION['name']; ?>"
                                   readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-telephone-fill"></i>
                                </span>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       placeholder="Enter your phone number"
                                       required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trip Name</label>
                            <input type="text"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($trip_name); ?>"
                                   readonly>

                            <input type="hidden"
                                   name="trip_name"
                                   value="<?php echo htmlspecialchars($trip_name); ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Number of Seats</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                                <input type="number"
                                       name="seats"
                                       class="form-control"
                                       min="1"
                                       required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-check-circle-fill"></i>
                            Confirm Booking
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
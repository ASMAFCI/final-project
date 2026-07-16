<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];
    $user_id = $_SESSION['id'];

    // Get booking data
    $bookingQuery = "SELECT trip_name, seats
                     FROM bookings
                     WHERE id='$id' AND user_id='$user_id'";

    $bookingResult = mysqli_query($conn, $bookingQuery);

    if(mysqli_num_rows($bookingResult) > 0){

        $booking = mysqli_fetch_assoc($bookingResult);

        $trip_name = $booking['trip_name'];
        $bookedSeats = $booking['seats'];

        // Get current trip seats
        $tripQuery = "SELECT seats
                      FROM trips
                      WHERE trip_name='$trip_name'";

        $tripResult = mysqli_query($conn, $tripQuery);
        $trip = mysqli_fetch_assoc($tripResult);

        $newSeats = $trip['seats'] + $bookedSeats;

        // Update seats
        $update = "UPDATE trips
                   SET seats='$newSeats'
                   WHERE trip_name='$trip_name'";

        mysqli_query($conn, $update);

        // Delete booking
        $delete = "DELETE FROM bookings
                   WHERE id='$id' AND user_id='$user_id'";

        mysqli_query($conn, $delete);
    }

    header("Location: my_booking.php");
    exit();

}else{

    header("Location: my_booking.php");
    exit();

}
?>
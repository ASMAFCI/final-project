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

$trip_name = $_POST['trip_name'];
$destination = $_POST['destination'];
$date = $_POST['date'];
$price = $_POST['price'];
$seats = $_POST['seats'];

$sql = "INSERT INTO trips (trip_name,destination,date,price,seats)
VALUES ('$trip_name','$destination','$date','$price','$seats')";

if(mysqli_query($conn,$sql)){
    header("Location: admin.php");
    exit();
}else{
    echo "Error: " . mysqli_error($conn);
}
?>
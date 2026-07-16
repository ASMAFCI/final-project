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

$sql = "DELETE FROM trips WHERE id='$id'";

if(mysqli_query($conn,$sql)){
    header("Location: admin.php");
    exit();
}else{
    echo "Error: " . mysqli_error($conn);
}
?>
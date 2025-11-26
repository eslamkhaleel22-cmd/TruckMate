<?php //session_truck
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db = "truckmate";

$conn = new mysqli($host, $user, $pass, $db); 
if ($conn->connect_error) die("Connection failed");

if (isset($_GET['truck_id'])) {
    $_SESSION['selected_truck'] = $_GET['truck_id'];
}

$selectedTruck = isset($_SESSION['selected_truck']) ? $_SESSION['selected_truck'] : null;

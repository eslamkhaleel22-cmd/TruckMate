<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$brand = $_POST['brand'] ?? '';
$model = $_POST['model'] ?? '';

if ($brand && $model) {
    $stmt = $conn->prepare("INSERT INTO trucks (user_id, brand, model) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $brand, $model);
    if ($stmt->execute()) {
        header("Location: truck_select.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>

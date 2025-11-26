<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("INSERT INTO expenses (type, amount, date, notes) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $type, $amount, $date, $notes);
    $success = $stmt->execute();

    echo json_encode(["success" => $success]);
    exit;
}
?>

<?php //save_expense_oil.php
header('Content-Type: application/json');
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $truck_id = $_POST['truck_id'] ?? null;
    $expenses_data = $_POST['expenses_data'] ?? null;
    $date = $_POST['date'] ?? null;
    $day = $_POST['day'] ?? null;
    $notes = $_POST['notes'] ?? '';

    if (!$truck_id || !$expenses_data || !$date) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, truck_id, expenses_data, date, day, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $user_id, $truck_id, $expenses_data, $date, $day, $notes);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    exit;
}
?>

<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['selected_truck'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$truck_id = $_SESSION['selected_truck'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $type = $_POST['type'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $date = $_POST['date'] ?? '';
    $day = $_POST['day'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if ($type && $amount && $date && $day) {
        $stmt = $conn->prepare("INSERT INTO income (truck_id, user_id, type, amount, date, day, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdsss", $truck_id, $user_id, $type, $amount, $date, $day, $notes);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    }
}
?>

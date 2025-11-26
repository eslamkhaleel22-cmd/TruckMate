<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

include 'connection.php';

$truck_id = $_POST['truck_id'] ?? null;
$date = $_POST['date'] ?? null;
$day = $_POST['day'] ?? null;
$revenues_json = $_POST['revenues_data'] ?? null;
$notes = $_POST['notes'] ?? '';

if (!$truck_id || !$date || !$revenues_json) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$revenues = json_decode($revenues_json, true);
if (json_last_error() !== JSON_ERROR_NONE || !is_array($revenues)) {
    echo json_encode(['success' => false, 'message' => 'Invalid revenue data']);
    exit;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO revenues (truck_id, type, amount, date, day, notes, user_id, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    foreach ($revenues as $rev) {
        $type = $rev['type'];
        $amount = floatval($rev['amount']);
        $stmt->bind_param(
            "isdsssi",
            $truck_id,
            $type,
            $amount,
            $date,
            $day,
            $notes,
            $_SESSION['user_id']
        );
        $stmt->execute();
    }

    $stmt->close();
    echo json_encode(['success' => true, 'message' => 'Revenue saved successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: '.$e->getMessage()]);
}

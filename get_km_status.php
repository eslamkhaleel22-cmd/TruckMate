<?php
header('Content-Type: application/json');
include 'connection.php';

$truck_id = 1;
$oil_limit = 15000;

$res = $conn->query("SELECT km_current FROM trucks WHERE truck_id = $truck_id");

if ($res && $row = $res->fetch_assoc()) {
    echo json_encode([
        'success' => true,
        'km_current' => (int)$row['km_current'],
        'oil_limit' => $oil_limit
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not fetch data']);
}

$conn->close();
?>

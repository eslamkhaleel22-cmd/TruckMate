<?php //set_selected_truck.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['truck_id'])) {
    echo json_encode(['success' => false, 'message' => 'No truck_id provided']);
    exit;
}

$truck_id = intval($data['truck_id']);

// اتصال بقاعدة البيانات
include 'connection.php';

// تحقق من أن الشاحنة تخص المستخدم الحالي
$stmt = $conn->prepare("SELECT id FROM trucks WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $truck_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Truck not found or unauthorized']);
    exit;
}

// حفظ الشاحنة المختارة في الجلسة
$_SESSION['selected_truck'] = $truck_id;

echo json_encode(['success' => true]);
?>

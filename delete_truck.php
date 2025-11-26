<?php
session_start();
include 'connection.php';

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

// تحقق من استقبال ID الشاحنة
if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Truck ID not provided']);
    exit();
}

$truck_id = intval($_POST['id']);

// تحقق أن الشاحنة تخص المستخدم
$stmt = $conn->prepare("SELECT id FROM trucks WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $truck_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Truck not found or not authorized']);
    exit();
}
$stmt->close();

// حذف المصاريف المرتبطة أولاً (إذا أردت الحفاظ على السلامة المرجعية)
$conn->query("DELETE FROM expenses WHERE truck_id = $truck_id");

// حذف الشاحنة
$stmt = $conn->prepare("DELETE FROM trucks WHERE id = ?");
$stmt->bind_param("i", $truck_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete truck']);
}

$stmt->close();
$conn->close();
?>

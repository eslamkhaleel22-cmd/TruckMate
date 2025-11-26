<?php
// save_driver_expenses.php
session_start();
include 'connection.php';

// تفعيل عرض الأخطاء أثناء التطوير
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// التحقق من تسجيل الدخول
$userId = $_POST['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'unknown';

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

// جلب البيانات من POST
$expenseType = trim($_POST['expense_type'] ?? '');
$amount = trim($_POST['amount'] ?? '');
$date = trim($_POST['date'] ?? '');
$day = trim($_POST['day'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// التحقق من الحقول المطلوبة
if (empty($expenseType) || empty($amount) || empty($date) || empty($day)) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

// تحويل المبلغ إلى float للتأكد من صحة البيانات
$amount = (float)$amount;

// التأكد من صحة التاريخ
if (!strtotime($date)) {
    echo json_encode(['success' => false, 'message' => 'Invalid date']);
    exit;
}

// تحضير الاستعلام للحماية من SQL Injection
$stmt = $conn->prepare("INSERT INTO driver_expenses (user_id, username, expense_type, amount, date, day, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

// إضافة وقت الإنشاء
$date_created = date('Y-m-d H:i:s');

// ربط المتغيرات
$stmt->bind_param("issdssss", $userId, $username, $expenseType, $amount, $date, $day, $notes, $date_created);

// تنفيذ الاستعلام
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>

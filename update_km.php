<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $truck_id = intval($_POST['truck_id']);
    $km_current = intval($_POST['km_current']);

    // تحديث الكيلومترات الحالية
    $stmt = $conn->prepare("UPDATE trucks SET km_current = ? WHERE truck_id = ?");
    $stmt->bind_param("ii", $km_current, $truck_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ تم تحديث الكيلومترات بنجاح.";
    } else {
        $_SESSION['message'] = "❌ خطأ أثناء تحديث البيانات.";
    }

    $stmt->close();
    header("Location: truck.php"); // رجع للصفحة الرئيسية
    exit();
}
?>

<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $truck_id = intval($_POST['truck_id']);
    $km_at_last_oil_change = intval($_POST['km_at_last_oil_change']);
    $last_oil_change_date = $_POST['last_oil_change_date'];

    // تحديث بيانات الزيت
    $stmt = $conn->prepare("
        UPDATE trucks 
        SET km_at_last_oil_change = ?, last_oil_change_date = ?
        WHERE truck_id = ?
    ");
    $stmt->bind_param("isi", $km_at_last_oil_change, $last_oil_change_date, $truck_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ تم تسجيل تغيير الزيت بنجاح.";
    } else {
        $_SESSION['message'] = "❌ خطأ أثناء حفظ البيانات.";
    }

    $stmt->close();
    header("Location: truck.php"); // رجع للصفحة الرئيسية
    exit();
}
?>

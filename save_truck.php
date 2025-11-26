<?php //save_truck.php
include 'db.php';

$user_id = 1; // مثال: تستخدم الـ session أو تسجيل دخول لاحقاً
$truck_type_id = intval($_POST['truck_type_id']);
$license_plate = $_POST['license_plate'];
$km_current = intval($_POST['km_current']);

$stmt = $conn->prepare("INSERT INTO trucks (user_id, truck_type_id, license_plate, km_current) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iisi", $user_id, $truck_type_id, $license_plate, $km_current);

if ($stmt->execute()) {
    echo "Truck added successfully.";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>

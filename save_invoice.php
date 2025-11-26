<?php
session_start();
include 'connection.php';

if (!isset($_POST['id']) || !isset($_POST['text'])) {
    echo "Invalid request";
    exit();
}

$truck_id = intval($_POST['id']);
$raw_text = mysqli_real_escape_string($conn, $_POST['text']);

// جلب آخر رقم فاتورة للشاحنة
$sql = "SELECT MAX(invoice_number_per_truck) AS max_num FROM invoices WHERE truck_id = $truck_id";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
$next_num = ($row['max_num'] ?? 0) + 1;

// إدخال الفاتورة
$sql = "INSERT INTO invoices (truck_id, raw_text, invoice_number_per_truck) 
        VALUES ($truck_id, '$raw_text', $next_num)";

if (mysqli_query($conn, $sql)) {
    echo "Invoice saved successfully as #$next_num";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

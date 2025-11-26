<?php
session_start();
include 'connection.php';

if (!isset($_GET['id'])) {
    echo "Invalid request";
    exit();
}

$invoice_id = intval($_GET['id']);

// جلب truck_id للفاتورة
$res = mysqli_query($conn, "SELECT truck_id, invoice_number_per_truck FROM invoices WHERE id = $invoice_id");
$row = mysqli_fetch_assoc($res);
if (!$row) {
    echo "Invoice not found";
    exit();
}
$truck_id = $row['truck_id'];
$invoice_num = $row['invoice_number_per_truck'];

// حذف الفاتورة
mysqli_query($conn, "DELETE FROM invoices WHERE id = $invoice_id");

// إعادة ترقيم الفواتير المتبقية للشاحنة
mysqli_query($conn, "
    SET @num := 0;
    UPDATE invoices 
    SET invoice_number_per_truck = (@num := @num + 1) 
    WHERE truck_id = $truck_id
    ORDER BY created_at ASC
");

echo "Invoice deleted and numbers updated";
?>

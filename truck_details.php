<?php
session_start();

if (!isset($_SESSION['selected_truck'])) {
    header("Location: truck_select.php");
    exit();
}

$truck_id = $_SESSION['selected_truck'];

// اتصال قاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$db = "truckmate";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب بيانات الشاحنة من قاعدة البيانات
$stmt = $conn->prepare("
    SELECT id AS truck_id, plate_number, brand, model, km_current, last_oil_change_date, oil_limit_km, oil_limit_days
    FROM trucks 
    WHERE id = ?
");
$stmt->bind_param("s", $truck_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='text-align:center; color:red;'>Truck not found.</p>";
    exit();
}

$truck = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Truck Details</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg,rgb(242, 244, 247),rgb(151, 191, 255));
      margin: 0;
      padding: 0;
      color: #333;
      display: flex;
    }

    .container {
      max-width: 700px;
      background: white;
      margin: 40px auto;
      border-radius: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      padding: 30px 40px;
      flex: 1;
    }

    h1 {
      color: #04befe;
      margin-bottom: 25px;
      font-weight: 700;
      font-size: 32px;
      text-align: center;
    }

    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 15px 0;
      border-bottom: 1px solid #eee;
      font-size: 18px;
    }

    .detail-label {
      color: #555;
      font-weight: 600;
      flex: 1;
    }

    .detail-value {
      flex: 1.5;
      text-align: right;
      color: #222;
      font-weight: 500;
    }

    .icon {
      font-size: 26px;
      margin-right: 8px;
      color: white;
    }
  </style>
</head>
<body>

<?php 
include 'sidebar.php';
?>

<div class="container">
  <h1><i class="fas fa-truck icon"></i> Truck Details</h1>

  <div class="detail-row">
    <div class="detail-label">Brand:</div>
    <div class="detail-value"><?= htmlspecialchars($truck['brand'] ?? '-') ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Model:</div>
    <div class="detail-value"><?= htmlspecialchars($truck['model'] ?? '-') ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Current KM:</div>
    <div class="detail-value"><?= htmlspecialchars($truck['km_current'] ?? '-') ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Last Oil Change:</div>
    <div class="detail-value"><?= htmlspecialchars($truck['last_oil_change_date'] ?? '-') ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Oil Limit (KM):</div>
    <div class="detail-value"><?= htmlspecialchars($truck['oil_limit_km'] ?? '-') ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Oil Limit (Days):</div>
    <div class="detail-value"><?= htmlspecialchars($truck['oil_limit_days'] ?? '-') ?></div>
  </div>
</div>

</body>
</html>

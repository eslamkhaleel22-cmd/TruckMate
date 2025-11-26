<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['selected_truck'])) {
    echo "🚛 No truck selected!";
    exit();
}

$truck_id = $_SESSION['selected_truck'];

// 🔹 Handle all POST submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Update Current KM
    if (isset($_POST['km_current'])) {
        $km_current = intval($_POST['km_current']);
        $stmt = $conn->prepare("UPDATE trucks SET km_current = ? WHERE id = ?");
        $stmt->bind_param("ii", $km_current, $truck_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "✅ Current KM updated successfully.";
        header("Location: maintenance.php");
        exit();
    }

    // Oil Change
    if (isset($_POST['km_at_last_oil_change'], $_POST['last_oil_change_date'])) {
        $km_oil = intval($_POST['km_at_last_oil_change']);
        $date_oil = $_POST['last_oil_change_date'];
        $stmt = $conn->prepare("UPDATE trucks SET km_at_last_oil_change = ?, last_oil_change_date = ? WHERE id = ?");
        $stmt->bind_param("isi", $km_oil, $date_oil, $truck_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "✅ Oil change logged successfully.";
        header("Location: maintenance.php");
        exit();
    }

    // Tires Check
    if (isset($_POST['tires_last_check_km'], $_POST['tires_last_check_date'])) {
        $tires_km = intval($_POST['tires_last_check_km']);
        $tires_date = $_POST['tires_last_check_date'];
        $stmt = $conn->prepare("UPDATE trucks SET tires_last_check_km = ?, tires_last_check_date = ? WHERE id = ?");
        $stmt->bind_param("isi", $tires_km, $tires_date, $truck_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "✅ Tires check logged successfully.";
        header("Location: maintenance.php");
        exit();
    }

    // Oil Limits
    if (isset($_POST['oil_limit_km'], $_POST['oil_limit_days'])) {
        $limit_km = intval($_POST['oil_limit_km']);
        $limit_days = intval($_POST['oil_limit_days']);
        $stmt = $conn->prepare("UPDATE trucks SET oil_limit_km = ?, oil_limit_days = ? WHERE id = ?");
        $stmt->bind_param("iii", $limit_km, $limit_days, $truck_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "✅ Oil limits updated successfully.";
        header("Location: maintenance.php");
        exit();
    }
}

// 🔹 Get Truck Data
$stmt = $conn->prepare("SELECT * FROM trucks WHERE id = ?");
$stmt->bind_param("i", $truck_id);
$stmt->execute();
$result = $stmt->get_result();
$truck = $result->fetch_assoc();
$stmt->close();

// حساب حالة الزيت
$km_passed = $truck['km_current'] - $truck['km_at_last_oil_change'];
$days_passed = !empty($truck['last_oil_change_date']) ? (new DateTime())->diff(new DateTime($truck['last_oil_change_date']))->days : 0;
$needsOil = ($km_passed >= $truck['oil_limit_km']) || ($days_passed >= $truck['oil_limit_days']);

// حساب حالة الإطارات
$tires_km_passed = isset($truck['tires_last_check_km']) ? $truck['km_current'] - $truck['tires_last_check_km'] : 0;
$tires_days_passed = isset($truck['tires_last_check_date']) && !empty($truck['tires_last_check_date'])
    ? (new DateTime())->diff(new DateTime($truck['tires_last_check_date']))->days
    : 0;
$needsTiresCheck = false;
if (isset($truck['tires_check_interval_km'], $truck['tires_check_interval_days'])) {
    $needsTiresCheck = ($tires_km_passed >= $truck['tires_check_interval_km']) || ($tires_days_passed >= $truck['tires_check_interval_days']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TruckMate - Maintenance</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
  body { margin:0; font-family:'Segoe UI',sans-serif; background:linear-gradient(135deg,rgba(81,119,177,1),rgb(151,191,255)); }
  .container { max-width:1000px; margin:30px auto; padding:15px; display:grid; grid-template-columns: repeat(auto-fill,minmax(250px,1fr)); gap:20px; }
  .message { padding:10px 18px; border-radius:8px; margin-bottom:18px; font-weight:bold; grid-column:1/-1; }
  .success { background:#e6ffed; color:#16a34a; border-left:4px solid #16a34a; }
  .card { background:#fff; border-radius:16px; padding:18px; box-shadow:0 6px 15px rgba(0,0,0,0.06); transition:0.3s; display:flex; flex-direction:column; justify-content:space-between; min-height:250px; }
  .card:hover { box-shadow:0 10px 20px rgba(0,0,0,0.1); }
  h3, .truck-title { font-size:18px; font-weight:bold; color:#0284c7; display:flex; align-items:center; gap:8px; margin-top:0; margin-bottom:12px; }
  .info { font-size:13px; margin:6px 0; color:#555; }
  .status-box { padding:10px; border-radius:10px; font-size:14px; font-weight:bold; text-align:center; margin-top:auto; display:flex; align-items:center; justify-content:center; gap:6px; }
  .status-ok { background:#e6ffed; color:#16a34a; border:1px solid #16a34a; }
  .status-alert { background:#fff4e5; color:#d97706; border:1px solid #d97706; }
  .form-group { margin:8px 0; }
  .form-group input { padding:8px; border:1px solid #ccc; border-radius:6px; font-size:13px; width:90%; margin-left:auto; display:block; }
  .btn { background:#0284c7; color:white; border:none; padding:8px 12px; border-radius:8px; cursor:pointer; font-size:13px; margin-top:8px; width:100%; }
  .btn:hover { background:#0369a1; }
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">

<?php if(isset($_SESSION['message'])): ?>
  <div class="message success">
    <?= $_SESSION['message'] ?>
  </div>
  <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<!-- Truck Info -->
<div class="card">
  <div class="truck-title">
    <i class="fa-solid fa-truck"></i>
    <?= htmlspecialchars($truck['brand']." ".$truck['model']) ?> 
    (<?= htmlspecialchars($truck['plate_number']) ?>)
  </div>
  <p class="info"><i class="fa-solid fa-road"></i> Current KM: <b><?= number_format($truck['km_current']) ?> km</b></p>
  <div class="status-box <?= $needsOil ? 'status-alert' : 'status-ok' ?>">
    <i class="fa-solid <?= $needsOil ? 'fa-triangle-exclamation' : 'fa-circle-check' ?>"></i>
    <?= $needsOil ? "Oil change required!" : "Oil status OK" ?>
  </div>

  <!-- Form Update KM -->
  <form method="post">
    <div class="form-group">
      <label>Update Current KM:</label>
      <input type="number" name="km_current" value="<?= $truck['km_current'] ?>" required>
    </div>
    <button class="btn" type="submit">Update KM</button>
  </form>

  <!-- Form Oil Change -->
  <form method="post">
    <div class="form-group">
      <label>KM at Last Oil Change:</label>
      <input type="number" name="km_at_last_oil_change" value="<?= $truck['km_at_last_oil_change'] ?>" required>
    </div>
    <div class="form-group">
      <label>Date of Last Oil Change:</label>
      <input type="date" name="last_oil_change_date" value="<?= $truck['last_oil_change_date'] ?>" required>
    </div>
    <button class="btn" type="submit">Save Oil Change</button>
  </form>

  <!-- Form Oil Limits -->
  <form method="post">
    <div class="form-group">
      <label>Oil Limit KM:</label>
      <input type="number" name="oil_limit_km" value="<?= $truck['oil_limit_km'] ?>" required>
    </div>
    <div class="form-group">
      <label>Oil Limit Days:</label>
      <input type="number" name="oil_limit_days" value="<?= $truck['oil_limit_days'] ?>" required>
    </div>
    <button class="btn" type="submit">Save Oil Limits</button>
  </form>
</div>

<!-- Tires Info -->
<div class="card">
  <h3><i class="fa-solid fa-circle-notch"></i> Tires Check</h3>
  <p class="info"><i class="fa-solid fa-road"></i> KM at Last Tires Check: <b><?= number_format($truck['tires_last_check_km'] ?? 0) ?> km</b></p>
  <p class="info"><i class="fa-solid fa-calendar-days"></i> Last Tires Check Date: <b><?= $truck['tires_last_check_date'] ?? '-' ?></b></p>
  <p class="info"><i class="fa-solid fa-clock"></i> KM since last check: <b><?= number_format($tires_km_passed) ?> km</b></p>
  <p class="info"><i class="fa-solid fa-clock"></i> Days since last check: <b><?= $tires_days_passed ?> days</b></p>

  <div class="status-box <?= $needsTiresCheck ? 'status-alert' : 'status-ok' ?>">
    <i class="fa-solid <?= $needsTiresCheck ? 'fa-triangle-exclamation' : 'fa-circle-check' ?>"></i>
    <?= $needsTiresCheck ? "Tires check required!" : "Tires status OK" ?>
  </div>

  <!-- Form Tires Check -->
  <form method="post">
    <div class="form-group">
      <label>KM at Last Tires Check:</label>
      <input type="number" name="tires_last_check_km" value="<?= $truck['tires_last_check_km'] ?? 0 ?>" required>
    </div>
    <div class="form-group">
      <label>Date of Last Tires Check:</label>
      <input type="date" name="tires_last_check_date" value="<?= $truck['tires_last_check_date'] ?? '' ?>" required>
    </div>
    <button class="btn" type="submit">Save Tires Check</button>
  </form>
</div>

</div>
</body>
</html>

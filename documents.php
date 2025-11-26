<?php
session_start();
include 'sidebar.php';

$host = "localhost";
$user = "root";
$password = "";
$db = "truckmate";
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$view = $_GET['view'] ?? 'truck';

// التحقق من الجلسة
if (!isset($_SESSION['selected_truck'])) {
    echo "<p style='color:red; text-align:center;'>Please select a truck first.</p>";
    exit;
}
$selectedTruck = intval($_SESSION['selected_truck']);

if ($view === 'truck') {
    $title = "Truck Expenses";
} else {
    if (!isset($_SESSION['username'])) {
        echo "<p style='color:red; text-align:center;'>Please select a driver first.</p>";
        exit;
    }
    $driver_id = $_SESSION['username'];
    $title = "Driver Expenses";
}

// إضافة مصروف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_expense'])) {
    $expense_type = $_POST['expense_type'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $date = $_POST['date'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $day = date('l', strtotime($date));

    if ($view === 'truck') {
        $user_id = 0;
        $stmtAdd = $conn->prepare("INSERT INTO expenses (user_id, truck_id, type, amount, date, day, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtAdd->bind_param("iisdsss", $user_id, $selectedTruck, $expense_type, $amount, $date, $day, $notes);
    } else {
        $stmtAdd = $conn->prepare("INSERT INTO driver_expenses (username, truck_id, expense_type, amount, date, day, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtAdd->bind_param("sisdsss", $driver_id, $selectedTruck, $expense_type, $amount, $date, $day, $notes);
    }
    $stmtAdd->execute();
    header("Location: documents.php?view=$view");
    exit();
}

// حذف
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if ($view === 'truck') {
        $stmtDelete = $conn->prepare("DELETE FROM expenses WHERE id = ?");
    } else {
        $stmtDelete = $conn->prepare("DELETE FROM driver_expenses WHERE id = ?");
    }
    $stmtDelete->bind_param("i", $delete_id);
    $stmtDelete->execute();
    header("Location: documents.php?view=" . $view);
    exit();
}

// فلترة
$filter_type = $_GET['filter_type'] ?? '';
$filter_month = $_GET['filter_month'] ?? '';
$filter_year = $_GET['filter_year'] ?? '';

$sql = "";
$params = [];
$types = "";

if ($view === 'truck') {
    $sql = "SELECT * FROM expenses WHERE truck_id = ?";
    $params[] = $selectedTruck;
    $types .= "i";
} else {
    $sql = "SELECT * FROM driver_expenses WHERE username = ? AND truck_id = ?";
    $params[] = $driver_id;
    $params[] = $selectedTruck;
    $types .= "si";
}

if (!empty($filter_type)) {
    $sql .= " AND " . ($view === 'truck' ? "type" : "expense_type") . " = ?";
    $params[] = $filter_type;
    $types .= "s";
}

if (!empty($filter_month)) {
    $sql .= " AND MONTH(date) = ?";
    $params[] = intval($filter_month);
    $types .= "i";
}

if (!empty($filter_year)) {
    $sql .= " AND YEAR(date) = ?";
    $params[] = intval($filter_year);
    $types .= "i";
}

$sql .= " ORDER BY date DESC";
$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$totalAmount = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <meta charset="UTF-8">
  <title><?php echo $title; ?></title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg,rgba(81, 119, 177, 1),rgb(151, 191, 255)); }
    h2 { text-align: center; margin-bottom: 20px; }
    .switch-btn { padding: 8px 16px; border-radius: 8px; color: #fff; text-decoration: none; font-size:14px; }
    .switch-truck { background:#04befe; }
    .switch-driver { background:#2ecc71; }
    .table-wrapper { width:80%; max-width:900px; margin:auto; background:#fff; padding:15px; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); font-size:14px; }

    table { width:100%; border-collapse: collapse; margin-top:15px; table-layout: fixed; }
    th, td { padding:8px 10px; text-align:center; border-bottom:1px solid #ddd; word-wrap: break-word; }
    th { background:#04befe; color:white; font-size:13px; }
    tr:hover { background:#f9f9f9; }
    button.delete { padding:4px 8px; font-size:12px; border:none; border-radius:5px; cursor:pointer; background:#e74c3c; color:white; }

    form.filter-form {
        display:flex;
        justify-content:center;
        flex-wrap:wrap;
        gap:10px;
        margin-bottom:15px;
        align-items:center;
    }

    form.filter-form select,
    form.filter-form input {
        padding:6px 10px;
        border-radius:6px;
        border:1px solid #ccc;
        font-size:13px;
        outline:none;
    }

    form.filter-form button {
        padding:6px 12px;
        border:none;
        border-radius:6px;
        background:#04befe;
        color:#fff;
        font-size:13px;
        cursor:pointer;
    }

    form.filter-form label { font-size:13px; margin-right:5px; }
  </style>
</head>
<body>

<h2><?php echo $title; ?></h2>

<div style="text-align:center; margin-bottom:10px;">
<?php if ($view === 'truck'): ?>
  <a href="documents.php?view=driver" class="switch-btn switch-driver">Switch to Driver Expenses</a>
<?php else: ?>
  <a href="documents.php?view=truck" class="switch-btn switch-truck">Switch to Truck Expenses</a>
<?php endif; ?>
</div>

<div class="table-wrapper">

  <!-- 🔹 فلترة -->
  <form method="GET" class="filter-form">
    <input type="hidden" name="view" value="<?php echo $view; ?>">

    <label>Type:</label>
    <select name="filter_type">
      <option value="">All</option>
      <option value="Fuel" <?php if($filter_type=='Fuel') echo 'selected'; ?>>Fuel</option>
      <option value="Maintenance" <?php if($filter_type=='Maintenance') echo 'selected'; ?>>Maintenance</option>
      <option value="Toll" <?php if($filter_type=='Toll') echo 'selected'; ?>>Toll</option>
      <option value="Oil Change" <?php if($filter_type=='Oil Change') echo 'selected'; ?>>Oil Change</option>
      <option value="Insurance" <?php if($filter_type=='Insurance') echo 'selected'; ?>>Insurance</option>
      <option value="Other" <?php if($filter_type=='Other') echo 'selected'; ?>>Other</option>
    </select>

    <label>Month:</label>
    <select name="filter_month">
      <option value="">All</option>
      <?php
      for($m=1; $m<=12; $m++){
        $monthName = date('F', mktime(0,0,0,$m,10));
        echo "<option value='$m' ".($filter_month==$m?'selected':'').">$monthName</option>";
      }
      ?>
    </select>

    <label>Year:</label>
    <input type="number" name="filter_year" value="<?php echo htmlspecialchars($filter_year); ?>" placeholder="e.g. 2025">

    <button type="submit"><i class="fas fa-filter"></i> Apply</button>
  </form>

  <table>
    <tr>
      <th>Type</th>
      <th>Amount</th>
      <th>Date</th>
      <th>Notes</th>
      <th>Action</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $dayName = date('l', strtotime($row["date"]));
        $totalAmount += floatval($row["amount"]);
        $typeField = $view === 'truck' ? $row["type"] : $row["expense_type"];
        echo "<tr>";
        echo "<td>".htmlspecialchars($typeField)."</td>";
        echo "<td>".number_format((float)$row["amount"],2)." JOD</td>";
        echo "<td>".htmlspecialchars($row["date"])."<br><small>(".$dayName.")</small></td>";
        echo "<td style='text-align:left;'>".nl2br(htmlspecialchars($row["notes"]))."</td>";
        echo "<td><button class='delete' onclick='if(confirm(\"Delete this expense?\")){window.location.href=\"documents.php?view=$view&delete=".$row["id"]."\"}'><i class='fas fa-trash'></i></button></td>";
        echo "</tr>";
      }
      echo "<tr style='font-weight:bold;background:#f1f1f1;'><td style='text-align:right;' colspan='1'>Total:</td><td colspan='4'>".number_format($totalAmount,2)." JOD</td></tr>";
    } else {
      echo "<tr><td colspan='5'>No records found.</td></tr>";
    }
    ?>
  </table>

</div>

</body>
</html>

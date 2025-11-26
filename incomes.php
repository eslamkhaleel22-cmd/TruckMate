<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['selected_truck'])) {
    die("Please log in and select a truck first.");
}

$userId = $_SESSION['user_id'];
$truckId = $_SESSION['selected_truck'];

include 'connection.php';

// Total Revenues for the truck
$stmtRev = $conn->prepare("SELECT SUM(amount) as total_revenue FROM revenues WHERE user_id = ? AND truck_id = ?");
$stmtRev->bind_param("ii", $userId, $truckId);
$stmtRev->execute();
$resRev = $stmtRev->get_result()->fetch_assoc();
$totalRevenue = $resRev['total_revenue'] ?? 0;

// Total Expenses from expenses table
$stmtExp = $conn->prepare("SELECT SUM(amount) as total_expense FROM expenses WHERE user_id = ? AND truck_id = ?");
$stmtExp->bind_param("ii", $userId, $truckId);
$stmtExp->execute();
$resExp = $stmtExp->get_result()->fetch_assoc();
$totalExpense1 = $resExp['total_expense'] ?? 0;

// Total Expenses from driver_expenses table
$stmtDrvExp = $conn->prepare("SELECT SUM(amount) as total_driver_expense FROM driver_expenses WHERE user_id = ? AND truck_id = ?");
$stmtDrvExp->bind_param("ii", $userId, $truckId);
$stmtDrvExp->execute();
$resDrvExp = $stmtDrvExp->get_result()->fetch_assoc();
$totalExpense2 = $resDrvExp['total_driver_expense'] ?? 0;

// Total combined expenses
$totalExpense = $totalExpense1 + $totalExpense2;

// Net Income
$netIncome = $totalRevenue - $totalExpense;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TruckMate - Net Income</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, rgba(81, 119, 177, 1), rgb(151, 191, 255));
    margin: 0;
    padding: 0;
    color: #0d47a1;
}
.container {
    max-width: 900px;
    margin: 50px auto;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    padding: 40px 30px;
}
h1 { text-align: center; font-size: 2.5em; margin-bottom: 30px; color: #0d47a1; }
table { width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 1.1em; }
th, td { padding: 15px 20px; text-align: left; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
th { background-color: #04befe; color: #ffffff; font-weight: 600; border-radius: 10px; }
tr:nth-child(even) { background-color: #f1f8ff; }
tr:nth-child(odd) { background-color: #ffffff; }
.net-income { font-size: 1.5em; font-weight: bold; color: #0d47a1; text-align: center; margin-top: 30px; padding: 15px; border-radius: 12px; background-color: #bbdefb; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h1>Net Income for Truck #<?= htmlspecialchars($truckId) ?></h1>
    <table>
        <tr><th>Total Revenues</th><td>$<?= number_format($totalRevenue,2) ?></td></tr>
        <tr><th>Total Expenses (expenses + driver_expenses)</th><td>$<?= number_format($totalExpense,2) ?></td></tr>
        <tr><th>Net Income</th><td>$<?= number_format($netIncome,2) ?></td></tr>
    </table>
    <div class="net-income">
        <?= $netIncome >= 0 ? "Net Profit: $" . number_format($netIncome,2) : "Net Loss: $" . number_format(abs($netIncome),2) ?>
    </div>
</div>
</body>
</html>

<?php
require 'config.php';

$filter = $_GET['filter'] ?? '';

$where = '';
$now = new DateTime();

switch($filter){
    case 'current_month':
        $month = $now->format('m');
        $year = $now->format('Y');
        $where = "WHERE MONTH(date) = $month AND YEAR(date) = $year";
        break;
    case 'last_month':
        $lastMonth = $now->modify('-1 month')->format('m');
        $year = $now->format('Y');
        $where = "WHERE MONTH(date) = $lastMonth AND YEAR(date) = $year";
        break;
    case 'current_year':
        $year = $now->format('Y');
        $where = "WHERE YEAR(date) = $year";
        break;
}

$expenses = $pdo->query("SELECT * FROM expenses $where ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);
$fixed = $pdo->query("SELECT * FROM fixed_expenses $where ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>المصاريف</title>
</head>
<body>
<h2>المصاريف حسب الفلتر: <?php echo htmlspecialchars($filter); ?></h2>
<table border="1" cellpadding="5">
<tr><th>النوع</th><th>المبلغ</th><th>تاريخ</th><th>مدفوع؟</th></tr>
<?php foreach($expenses as $e): ?>
<tr>
<td><?php echo htmlspecialchars($e['type']); ?></td>
<td><?php echo $e['amount']; ?></td>
<td><?php echo $e['date']; ?></td>
<td>—</td>
</tr>
<?php endforeach; ?>
<?php foreach($fixed as $f): ?>
<tr>
<td><?php echo htmlspecialchars($f['type']); ?></td>
<td><?php echo $f['amount']; ?></td>
<td><?php echo $f['date']; ?></td>
<td><?php echo $f['paid'] ? '✔️' : '❌'; ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="home.php">رجوع للرئيسية</a>
</body>
</html>

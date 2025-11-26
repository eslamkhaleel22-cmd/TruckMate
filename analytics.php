<?php
session_start();

if (!isset($_SESSION['selected_truck'])) {
    die("Please select a truck first.");
}

$selectedTruck = $_SESSION['selected_truck'];

// بيانات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "truckmate";

$conn = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// افترض أن العمود الذي يربط المصاريف بالشاحنة هو truck_id وليس id
$sql = "SELECT type, SUM(amount) as total FROM expenses WHERE truck_id = ? GROUP BY type";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selectedTruck);
$stmt->execute();
$result = $stmt->get_result();

$expenseTypes = [];
$expenseTotals = [];
while ($row = $result->fetch_assoc()) {
    $expenseTypes[] = $row['type'];
    $expenseTotals[] = $row['total'];
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Analytics - Truck #<?php echo htmlspecialchars($selectedTruck); ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: 'Segoe UI', sans-serif; text-align: center; padding: 50px; background: linear-gradient(135deg,rgba(81,119,177,1),rgb(151,191,255)); color:#333; }
h1 { color:#04befe; margin-bottom:30px; }
canvas { max-width: 600px; margin: auto; }
button { margin: 15px 10px; padding: 10px 20px; background:#04befe; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s; }
button:hover { background:#0293c9; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<h1>Expenses Analytics</h1>

<?php if(empty($expenseTypes)): ?>
    <p>No expenses found for this truck.</p>
<?php else: ?>
    <canvas id="chartCanvas"></canvas>
    <div>
        <button onclick="toggleChartType()">🔄 Switch Chart Type</button>
    </div>

    <script>
    let chartType = 'pie';
    const ctx = document.getElementById('chartCanvas');

    let chart = new Chart(ctx, {
        type: chartType,
        data: {
            labels: <?php echo json_encode($expenseTypes); ?>,
            datasets: [{
                label: 'Truck Expenses',
                data: <?php echo json_encode($expenseTotals); ?>,
                backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#00C49F','#FF7F50','#BA55D3'],
                borderColor:'#fff',
                borderWidth:1
            }]
        },
        options: {
            responsive:true,
            plugins: {
                legend:{ position:'top' },
                title:{ display:true, text: 'Truck Expenses' }
            }
        }
    });

    function toggleChartType() {
        chart.destroy();
        chartType = chartType === 'pie' ? 'bar' : 'pie';
        chart = new Chart(ctx, chart.config);
    }
    </script>
<?php endif; ?>

</body>
</html>

<?php
session_start();
include 'sidebar.php';

$mysqli = new mysqli("localhost", "root", "", "truckmate");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}
$user_id = $_SESSION['user_id'];

// Fetch driver details
$result = $mysqli->query("SELECT * FROM users WHERE id = $user_id");
if (!$result || $result->num_rows == 0) {
    die("Driver data not found.");
}
$driver = $result->fetch_assoc();

// Fetch trucks linked to this driver (using user_id directly)
$trucks_result = $mysqli->query("
    SELECT *
    FROM trucks
    WHERE user_id = $user_id
");


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver Profile</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg,rgb(242, 244, 247),rgb(151, 191, 255));
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 900px;
    margin: 50px auto;
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 40px;
}
h1, h2 {
    text-align: center;
    color: #333;
}
.driver-info {
    margin-top: 20px;
    text-align: center;
}
.driver-info p {
    font-size: 18px;
    margin: 8px 0;
}
.trucks {
    margin-top: 30px;
}
.truck-card {
    background-color: #fdfdfd;
    border-left: 5px solid #04befe;
    padding: 20px 25px;
    margin-bottom: 20px;
    border-radius: 10px;
    transition: all 0.3s ease;
}
.truck-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
.truck-card p {
    margin: 5px 0;
    font-size: 16px;
}
.truck-card i {
    color: #04befe;
    margin-right: 8px;
}
.no-trucks {
    text-align: center;
    font-style: italic;
    color: #888;
    margin-top: 20px;
}
</style>
</head>
<body>

<div class="container">
    <h1>Driver Profile</h1>
    <div class="driver-info">
        <p><i class="fas fa-user"></i> <strong>Name:</strong> <?= htmlspecialchars($driver['username']) ?></p>
        <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <?= htmlspecialchars($driver['email']) ?></p>
    </div>

    <h2>Assigned Trucks</h2>
    <div class="trucks">
        <?php if ($trucks_result->num_rows > 0): ?>
            <?php while($truck = $trucks_result->fetch_assoc()): ?>
                <div class="truck-card">
                    <p><i class="fas fa-truck"></i> <strong>Truck Name:</strong> <?= htmlspecialchars($truck['truck_name']) ?></p>
                    <p><i class="fas fa-id-badge"></i> <strong>Plate Number:</strong> <?= htmlspecialchars($truck['plate_number']) ?></p>
                    <p><i class="fas fa-industry"></i> <strong>Brand:</strong> <?= htmlspecialchars($truck['brand']) ?></p>
                    <p><i class="fas fa-calendar-alt"></i> <strong>Model:</strong> <?= htmlspecialchars($truck['model']) ?></p>
                    <p><i class="fas fa-tachometer-alt"></i> <strong>Current KM:</strong> <?= htmlspecialchars($truck['km_current']) ?> km</p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-trucks">No trucks assigned to this driver.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

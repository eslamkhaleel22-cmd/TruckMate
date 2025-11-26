<?php
session_start();
include 'sidebar.php';

$mysqli = new mysqli("localhost", "root", "", "truckmate");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Check login
if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

$user_id = $_SESSION['user_id'];

// Save form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $truck_name = $_POST['truck_name'];
    $plate_number = $_POST['plate_number'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $max_load = $_POST['max_load'];

    // Check if truck exists for this driver
    $check = $mysqli->query("SELECT id FROM trucks WHERE user_id = $user_id");
    if ($check->num_rows > 0) {
        // Update existing
        $mysqli->query("
            UPDATE trucks SET 
                truck_name = '$truck_name',
                plate_number = '$plate_number',
                brand = '$brand',
                model = '$model',
                max_load = '$max_load'
            WHERE user_id = $user_id
        ");
    } else {
        // Insert new
        $mysqli->query("
            INSERT INTO trucks (user_id, truck_name, plate_number, brand, model, max_load)
            VALUES ($user_id, '$truck_name', '$plate_number', '$brand', '$model', '$max_load')
        ");
    }

    echo "<script>alert('Truck details saved successfully!');</script>";
}

// Fetch truck details if exists
$truck = [
    'truck_name' => '',
    'plate_number' => '',
    'brand' => '',
    'model' => '',
    'max_load' => ''
];
$res = $mysqli->query("SELECT * FROM trucks WHERE user_id = $user_id");
if ($res->num_rows > 0) {
    $truck = $res->fetch_assoc();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Truck</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
}
.container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h1 {
    text-align: center;
    color: #333;
}
label {
    display: block;
    margin: 15px 0 5px;
    color: #555;
}
input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    margin-top: 20px;
    width: 100%;
    background: #4CAF50;
    color: white;
    border: none;
    padding: 12px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #45a049;
}
</style>
</head>
<body>

<div class="container">
    <h1>My Truck</h1>
    <form method="POST">
        <label>Truck Name</label>
        <input type="text" name="truck_name" value="<?= htmlspecialchars($truck['truck_name']) ?>" required>

        <label>Plate Number</label>
        <input type="text" name="plate_number" value="<?= htmlspecialchars($truck['plate_number']) ?>" required>

        <label>Brand</label>
        <input type="text" name="brand" value="<?= htmlspecialchars($truck['brand']) ?>">

        <label>Model</label>
        <input type="text" name="model" value="<?= htmlspecialchars($truck['model']) ?>">

        <label>Max Load Capacity (KG)</label>
        <input type="number" step="0.1" name="max_load" value="<?= htmlspecialchars($truck['max_load']) ?>" required>

        <button type="submit">Save Truck Details</button>
    </form>
</div>

</body>
</html>

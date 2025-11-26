<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Truck Dashboard</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 900px;
    margin: 40px auto;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    padding: 30px;
}
h1 {
    text-align: center;
    color: #333;
}
.dashboard-section {
    margin-top: 30px;
}
.dashboard-section label {
    font-weight: bold;
    display: block;
    margin: 10px 0 5px;
}
.dashboard-section input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}
.dashboard-section button {
    margin-top: 20px;
    padding: 12px 20px;
    background-color: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.2s;
}
.dashboard-section button:hover {
    background-color: #45a049;
}
.result {
    margin-top: 20px;
    background-color: #f9fafb;
    padding: 15px 20px;
    border-left: 4px solid #4CAF50;
    border-radius: 8px;
    font-size: 18px;
}
</style>
</head>
<body>

<div class="container">
    <h1>Truck Dashboard</h1>

    <div class="dashboard-section">
        <label for="load">Current Load (kg):</label>
        <input type="number" id="load" placeholder="Enter truck load weight">

        <label for="distance">Distance (km):</label>
        <input type="number" id="distance" placeholder="Enter distance">

        <label for="fuelRate">Base Fuel Rate (L/100km):</label>
        <input type="number" id="fuelRate" placeholder="Enter truck base fuel rate">

        <button onclick="calculateFuel()">Calculate Expected Fuel</button>

        <div class="result" id="fuelResult"></div>
    </div>
</div>

<script>
function calculateFuel() {
    let load = parseFloat(document.getElementById('load').value) || 0;
    let distance = parseFloat(document.getElementById('distance').value) || 0;
    let baseRate = parseFloat(document.getElementById('fuelRate').value) || 0;

    // Simple formula: fuel increases 0.02 L/100km per 100kg
    let extraFuelRate = (load / 100) * 0.02;
    let totalRate = baseRate + extraFuelRate;
    let expectedFuel = (totalRate * distance) / 100;

    document.getElementById('fuelResult').innerHTML = 
        `Expected Fuel Consumption: <strong>${expectedFuel.toFixed(2)} L</strong>`;
}
</script>

</body>
</html>

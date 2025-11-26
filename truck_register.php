<?php
session_start();

// التأكد من أن المستخدم مسجل دخول
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Your First Vehicle</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #1a2a2e;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: white;
      border-radius: 15px;
      padding: 40px;
      width: 400px;
      box-shadow: 0px 0px 30px rgba(0,0,0,0.2);
      text-align: center;
    }
    .container img {
      width: 60px;
      margin-bottom: 20px;
    }
    .container h2 {
      margin-bottom: 30px;
    }
    .input-group {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 10px;
    }
    .input-group i {
      margin-right: 10px;
      color: #444;
    }
    .input-group input {
      border: none;
      outline: none;
      flex: 1;
      font-size: 16px;
    }
    .buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }
    .buttons button {
      padding: 10px 25px;
      border-radius: 25px;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }
    .cancel-btn {
      background-color: transparent;
      color: #007BFF;
      border: 1px solid #007BFF;
    }
    .register-btn {
      background-color: #007BFF;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="truck.jpg" alt="truck logo">
    <h2>Add your first vehicle</h2>
    <form action="save_truck.php" method="post">
      <div class="input-group">
        <i class="fas fa-car"></i>
        <input type="text" name="type" placeholder="Vehicle type" required>
      </div>
      <div class="input-group">
        <i class="fas fa-shield-alt"></i>
        <input type="text" name="manufacturer" placeholder="Manufacturer" required>
      </div>
      <div class="input-group">
        <i class="fas fa-car-side"></i>
        <input type="text" name="model" placeholder="Model" required>
      </div>
      <div class="input-group">
        <i class="fas fa-truck"></i>
        <input type="text" name="name" placeholder="Vehicle Name" required>
      </div>
      <div class="buttons">
        <button type="button" class="cancel-btn" onclick="window.location.href='logout.php'">Cancel</button>
        <button type="submit" class="register-btn">Register</button>
      </div>
    </form>
  </div>
</body>
</html>

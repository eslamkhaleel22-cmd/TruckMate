<?php
session_start();
include 'sidebar.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <meta charset="UTF-8" />
  <title>Expenses - Truck Manager</title>
  <style>
    body, html {
      margin: 0; padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg,rgba(81, 119, 177, 1),rgb(151, 191, 255));
      color: #111;
      height: 100vh;
      overflow-x: hidden;
    }

    .main-content {
      margin-left: 70px;
      padding: 80px 40px;
      transition: margin-left 0.3s ease;
    }
    .sidebar:hover ~ .main-content {
      margin-left: 230px;
    }

    .expenses-gateway {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      max-width: 900px;
      margin: 0 auto;
    }

    .card {
      background: white;
      color: #111;
      width: 280px;
      padding: 25px;
      text-align: center;
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.2);
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    .card .icon {
      font-size: 40px;
      margin-bottom: 15px;
    }

    .card.truck-expenses {
      border-top: 5px solid #04befe;
    }

    .card.driver-expenses {
      border-top: 5px solid #e74c3c;
    }

    .card p {
      color: #555;
      font-size: 14px;
      margin-top: 0;
    }

    @media (max-width: 700px) {
      .expenses-gateway {
        flex-direction: column;
        align-items: center;
      }
      .main-content {
        padding: 40px 20px;
        margin-left: 0;
      }
      .sidebar {
        width: 60px !important;
      }
      .sidebar:hover {
        width: 200px !important;
      }
      .sidebar:hover ~ .main-content {
        margin-left: 200px !important;
      }
    }
  </style>
</head>
<body>

<div class="main-content">
  <div class="expenses-gateway">
    <div class="card truck-expenses" onclick="location.href='index.php'">
      <div class="icon" style="color:#04befe;">🚛</div>
      <h3>Truck Expenses</h3>
      <p>Manage fuel, maintenance, oil changes, and more.</p>
    </div>

    <div class="card driver-expenses" onclick="location.href='driver_expenses.php'">
      <div class="icon" style="color:#e74c3c;">🧍‍♂️</div>
      <h3>Driver Expenses</h3>
      <p>Record meals, lodging, personal expenses, and allowances.</p>
    </div>
  </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <title>Truck Manager - Reports</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(120deg, #e0f7ff, #ffffff);
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 50px auto;
      padding: 30px;
    }

    h2 {
      color: #007acc;
      text-align: center;
      margin-bottom: 40px;
      font-size: 32px;
    }

    .report-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background: #ffffff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
      text-align: center;
      color: #007acc;
      font-weight: bold;
      font-size: 18px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
      background: #d0f0ff;
    }

    .table-container {
      margin-top: 40px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 15px 20px;
      text-align: left;
    }

    th {
      background-color: #007acc;
      color: #fff;
    }

    tr:nth-child(even) {
      background-color: #f2faff;
    }

    tr:hover {
      background-color: #d0f0ff;
    }

    .report-title {
      margin-top: 40px;
      font-size: 24px;
      color: #007acc;
    }
  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
  <h2>Reports</h2>

  <div class="report-cards">
    <div class="card" data-report="truckExpenses">Truck Expenses</div>
    <div class="card" data-report="driverExpenses">Driver Expenses</div>
    <div class="card" data-report="revenues">Revenues</div>
    <div class="card" data-report="incomes">Incomes</div>
  </div>

  <div class="table-container" id="reportContainer">
    <!-- التقرير سيظهر هنا -->
  </div>
</div>

<script>
const cards = document.querySelectorAll('.card');
const container = document.getElementById('reportContainer');

cards.forEach(card => {
  card.addEventListener('click', () => {
    const report = card.getAttribute('data-report');
    container.innerHTML = ''; // مسح التقرير القديم
    let html = '';

    if(report === 'truckExpenses'){
      html += '<h3 class="report-title">Truck Expenses</h3>';
      html += `<table>
                <tr><th>Date</th><th>Item</th><th>Amount</th></tr>
                <tr><td>2025-08-01</td><td>Fuel</td><td>$120</td></tr>
                <tr><td>2025-08-03</td><td>Oil Change</td><td>$50</td></tr>
              </table>`;
    } else if(report === 'driverExpenses'){
      html += '<h3 class="report-title">Driver Expenses</h3>';
      html += `<table>
                <tr><th>Date</th><th>Description</th><th>Amount</th></tr>
                <tr><td>2025-08-02</td><td>Meal</td><td>$20</td></tr>
                <tr><td>2025-08-04</td><td>Parking</td><td>$15</td></tr>
              </table>`;
    } else if(report === 'revenues'){
      html += '<h3 class="report-title">Revenues</h3>';
      html += `<table>
                <tr><th>Date</th><th>Trip</th><th>Revenue</th></tr>
                <tr><td>2025-08-01</td><td>Trip 101</td><td>$500</td></tr>
                <tr><td>2025-08-05</td><td>Trip 102</td><td>$450</td></tr>
              </table>`;
    } else if(report === 'incomes'){
      html += '<h3 class="report-title">Incomes</h3>';
      html += `<table>
                <tr><th>Date</th><th>Source</th><th>Amount</th></tr>
                <tr><td>2025-08-01</td><td>Trip Payment</td><td>$500</td></tr>
                <tr><td>2025-08-05</td><td>Bonus</td><td>$100</td></tr>
              </table>`;
    }

    container.innerHTML = html;
  });
});
</script>

</body>
</html>

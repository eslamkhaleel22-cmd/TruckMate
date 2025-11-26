<?php //driver_expenses
session_start(); 
include 'session_truck.php'; 
$userId = $_SESSION['user_id'] ?? null; 
if (!$userId) {
    die("Not authorized");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>TruckMate - Driver Expenses</title>

    <style>
      body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        color: white;
        background: linear-gradient(135deg,rgba(81, 119, 177, 1),rgb(151, 191, 255));
      }
      * { font-family: 'Segoe UI', sans-serif; }

      .F1 {
        height: 80px;
        width: 80%;
        background-color: white;
        padding: 20px;
        margin: 60px auto 20px auto;
        border-radius: 20px;
        box-shadow: 0 8px 9px rgba(18,1,1,0.2);
        border: 2px solid #04befe;
      }
      .F1 img {
        width: 150px;
        float: right;
      }
      .F2 {
        width: 80%;
        background-color: white;
        padding: 20px;
        margin: 0 auto 60px auto;
        border-radius: 20px;
        box-shadow: 0 8px 9px rgba(18,1,1,0.2);
        border: 2px solid #04befe;
        color: black;
      }
      .F2 h1 {
        margin: 10px 0 30px;
        text-decoration: underline tomato;
      }
      .form-group {
        margin-bottom: 20px;
      }
      .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
      }
      .form-group input,
      .form-group select,
      .form-group textarea {
        width: 50%;
        padding: 10px;
        border-radius: 10px;
        border: 2px solid #ccc;
        font-size: 16px;
        transition: 0.3s;
      }
      .form-group select {
        width: 51%;
      }
      .form-group input:focus,
      .form-group select:focus,
      .form-group textarea:focus {
        border-color: #04befe;
        box-shadow: 0 0 8px #04befe88;
        outline: none;
      }
      .form-button {
        padding: 12px;
        background-color: #04befe;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease;
        width: 20%;
      }
      .form-button:hover {
        background-color: #0394d4;
      }

      .custom-alert {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #04befe;
        color: white;
        padding: 25px 40px;
        border-radius: 20px;
        box-shadow: 0 0 15px rgba(0,0,0,0.4);
        font-size: 20px;
        font-weight: bold;
        z-index: 2000;
        opacity: 0;
        transition: opacity 0.4s ease;
        text-align: center;
      }
      .custom-alert.show {
        opacity: 1;
      }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <form class="F1">
      <img src="truck.png" alt="Driver Image" />
      <h1 style="padding: 0; margin: 0; font-family:'Lucida Sans', Geneva, Verdana, sans-serif; color:black;">TruckMate</h1>
    </form>

    <form class="F2" id="driverExpenseForm">
      <h1>Driver Expenses</h1>

      <!-- user_id hidden -->
      <input type="hidden" id="user_id" name="user_id" value="<?= htmlspecialchars($userId) ?>">

      <div class="form-group">
        <label for="expense_type">Expense Type</label>
        <select id="expense_type" name="expense_type" required>
          <option value="">Select</option>
          <option value="salary">Salary</option>
          <option value="bonus">Bonus</option>
          <option value="medical">Medical</option>
          <option value="lodging">Lodging</option>
          <option value="food">Food</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="form-group">
        <label for="amount">Amount (JOD)</label>
        <input type="number" id="amount" name="amount" placeholder="e.g. 100.00" min="0" step="0.01" required />
      </div>

      <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" required />
      </div>

      <div class="form-group">
        <label for="day">Day</label>
        <input type="text" id="day" name="day" readonly placeholder="Day will appear here" />
      </div>

      <div class="form-group">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Optional..."></textarea>
      </div>

      <button type="submit" class="form-button">Save Expense</button>
    </form>

    <div id="successAlert" class="custom-alert">Expense saved successfully!</div>

    <script>
      function getDayName(dateString) {
        const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        const d = new Date(dateString);
        return days[d.getDay()] || '';
      }

      document.getElementById('date').addEventListener('change', function() {
        document.getElementById('day').value = getDayName(this.value);
      });

      function showAlert(message) {
        const alertBox = document.getElementById("successAlert");
        alertBox.textContent = message;
        alertBox.classList.add("show");
        setTimeout(() => {
          alertBox.classList.remove("show");
        }, 3000);
      }

      document.getElementById('driverExpenseForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const user_id = document.getElementById('user_id').value.trim();
        const expenseType = document.getElementById('expense_type').value.trim();
        const amount = document.getElementById('amount').value.trim();
        const date = document.getElementById('date').value.trim();
        const day = document.getElementById('day').value.trim();
        const notes = document.getElementById('notes').value.trim();

        if (!expenseType || !amount || !date || !day) {
          alert("Please fill all required fields.");
          return;
        }

        const formData = new FormData();
        formData.append('user_id', user_id);
        formData.append('expense_type', expenseType);
        formData.append('amount', amount);
        formData.append('date', date);
        formData.append('day', day);
        formData.append('notes', notes);

        fetch('save_driver_expense.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if(data.success){
            showAlert("Expense saved successfully!");
            document.getElementById('driverExpenseForm').reset();
            document.getElementById('day').value = '';
          } else {
            alert("Failed to save expense: " + data.message);
          }
        })
        .catch(err => {
          alert("Error saving expense. Try again.");
          console.error(err);
        });
      });
    </script>
</body>
</html>

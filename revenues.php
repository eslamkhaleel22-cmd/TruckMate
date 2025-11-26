<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION['selected_truck'])) {
    die("Please select a truck first.");
}

$selectedTruck = $_SESSION['selected_truck'];
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TruckMate - Revenue Entry</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { margin: 0; font-family: 'Segoe UI', sans-serif; color: black; background: linear-gradient(135deg,rgba(81,119,177,1),rgb(151,191,255)); }
    .F1, .F2 { width: 80%; background-color: white; padding: 20px; margin: 40px auto; border-radius: 20px; box-shadow: 0 8px 9px rgba(18,1,1,0.2); border: 2px solid #04befe; color: black; }
    .F1 { display: flex; align-items: center; justify-content: space-between; height: 80px; }
    .F1 img { width: 150px; }
    .F2 h1 { margin: 10px 0 30px; text-decoration: underline tomato; }
    .form-group { margin-bottom: 20px; }
    .form-group label { font-weight: bold; display: block; margin-bottom: 6px; }
    .form-group input, .form-group select, .form-group textarea { width: 50%; padding: 10px; border-radius: 10px; border: 2px solid #ccc; font-size: 16px; transition: 0.3s; }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #04befe; box-shadow: 0 0 8px #04befe88; outline: none; }
    .form-button { padding: 12px; background-color: #04befe; color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s ease; width: 20%; }
    .form-button:hover { background-color: #0394d4; }
    #revenueSelector { margin-top: 10px; width: 200px; border: 2px solid #04befe; border-radius: 8px; padding: 8px 12px; cursor: pointer; font-weight: bold; display: flex; justify-content: space-between; align-items: center; background-color: white; color: #04befe; font-size: 16px; }
    #revenueSelector:hover { background-color: #e6f3ff; }

    .modal { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.4); z-index: 2000; backdrop-filter: blur(2px);}
    .modal-content.glass { background: rgba(255,255,255,0.25); backdrop-filter: blur(12px) saturate(180%); -webkit-backdrop-filter: blur(12px) saturate(180%); border-radius: 16px; border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 8px 24px rgba(0,0,0,0.2); color: #fff; width: 90%; max-width: 400px; margin: 100px auto; overflow: hidden;}
    .modal-header { padding: 16px; border-bottom: 1px solid rgba(255,255,255,0.2); display: flex; justify-content: space-between; align-items: center; color: #fff; font-weight: bold;}
    .modal-body { max-height: 300px; overflow: auto; padding: 12px; color: #fff;}
    .modal-footer { padding: 10px; display: flex; justify-content: space-between;}
    .modal-footer button { border: none; padding: 8px 12px; border-radius: 8px; font-size: 14px; cursor: pointer;}
    .add-btn { background-color: rgba(40,167,69,0.9); color: white; }
    .select-btn { background-color: rgba(4,190,254,0.9); color: white; }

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
      text-align: center;
      z-index: 2000;
      opacity: 0;
      transition: opacity 0.4s ease;
    }
    .custom-alert.show { opacity: 1; }
  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<form class="F1">
  <div style="display: flex; flex-direction: column; gap: 8px;">
    <h1>TruckMate</h1>
  </div>
  <img src="truck.png" alt="Truck Image" />
</form>

<div id="successAlert" class="custom-alert"></div>

<form class="F2" id="revenueForm">
  <h1>Revenue</h1>
  <input type="hidden" name="truck_id" id="truck_id" value="<?= htmlspecialchars($selectedTruck) ?>">

  <div class="form-group">
    <label>Revenue Type & Value</label>
    <div id="revenueSelector" onclick="openRevenueModal()">
      <span id="selectedRevenuesText">Select revenue types...</span>
      <i class="fa fa-chevron-down"></i>
    </div>
    <input type="hidden" id="selectedRevenues" name="revenues_data">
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
  <button type="submit" class="form-button">Save Revenue</button>
</form>

<div id="revenueModal" class="modal">
  <div class="modal-content glass">
    <div class="modal-header">
      <h3>Types of Revenue</h3>
      <span onclick="closeRevenueModal()" style="cursor:pointer;">&times;</span>
    </div>
    <div class="modal-body" id="revenueList"></div>
    <div style="padding:10px; border-top:1px solid rgba(255,255,255,0.2); font-weight:bold; color:white;">
      Total: <span id="totalRevenue">0.00</span> JOD
    </div>
    <div class="modal-footer">
      <button type="button" class="add-btn" onclick="addNewRevenueType()"><i class="fa fa-plus"></i> Add New</button>
      <button type="button" class="select-btn" onclick="selectRevenues()">Select</button>
    </div>
  </div>
</div>

<script>
document.getElementById('date').addEventListener('change', function() {
  const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  const d = new Date(this.value);
  document.getElementById('day').value = days[d.getDay()] || '';
});

let revenueTypes = ["Delivery","Freight","Other"];
function renderRevenueList() {
  const container = document.getElementById("revenueList");
  container.innerHTML = "";
  revenueTypes.forEach(type => {
    const row = document.createElement("div");
    row.style.display = "flex"; row.style.alignItems = "center"; row.style.marginBottom = "8px";
    const chk = document.createElement("input"); chk.type = "checkbox"; chk.style.marginRight = "8px";
    const lbl = document.createElement("span"); lbl.textContent = type; lbl.style.flex = "1";
    const val = document.createElement("input"); val.type = "number"; val.min = "0"; val.step = "0.01"; val.style.width = "80px"; val.style.marginLeft = "8px"; val.disabled = true;
    chk.addEventListener("change", () => { val.disabled = !chk.checked; if(!chk.checked) { val.value = ""; updateTotalRevenue(); }});
    val.addEventListener("input", updateTotalRevenue);
    row.appendChild(chk); row.appendChild(lbl); row.appendChild(val);
    container.appendChild(row);
  });
}
function updateTotalRevenue() {
  let total = 0;
  document.querySelectorAll("#revenueList div").forEach(row => {
    const chk = row.querySelector("input[type=checkbox]");
    const val = row.querySelector("input[type=number]");
    if(chk.checked && val.value) total += parseFloat(val.value);
  });
  document.getElementById("totalRevenue").textContent = total.toFixed(2);
}
function openRevenueModal() { renderRevenueList(); document.getElementById("revenueModal").style.display = "block"; }
function closeRevenueModal() { document.getElementById("revenueModal").style.display = "none"; }
function addNewRevenueType() {
  const name = prompt("Revenue type name:");
  if(name) { revenueTypes.push(name); renderRevenueList(); }
}
function selectRevenues() {
  let selected = [];
  document.querySelectorAll("#revenueList div").forEach(row => {
    const chk = row.querySelector("input[type=checkbox]");
    const val = row.querySelector("input[type=number]");
    if(chk.checked && val.value) selected.push({type: row.querySelector("span").textContent, value: parseFloat(val.value)});
  });
  document.getElementById("selectedRevenuesText").textContent = selected.map(s => s.type+": "+s.value).join(", ");
  document.getElementById("selectedRevenues").value = JSON.stringify(selected);
  closeRevenueModal();
}

document.getElementById("revenueForm").addEventListener("submit", function(e){
  e.preventDefault();
  // يمكنك هنا إرسال البيانات بالـ AJAX أو بأي طريقة تريد
  showAlert("Revenue saved successfully!");
  this.reset();
  document.getElementById("selectedRevenuesText").textContent = "Select revenue types...";
});

function showAlert(message){
  const alert = document.getElementById("successAlert");
  alert.textContent = message;
  alert.classList.add("show");
  setTimeout(()=> alert.classList.remove("show"), 2500);
}
</script>
</body>
</html>

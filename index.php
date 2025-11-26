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
<title>TruckMate - Expense Entry</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { margin:0; font-family:'Segoe UI', sans-serif; color:black; background:linear-gradient(135deg,rgba(81,119,177,1),rgb(151,191,255)); }
* { font-family:'Segoe UI', sans-serif; }
.F1 { height:80px; width:80%; background:white; padding:20px; margin:60px auto 20px auto; border-radius:20px; box-shadow:0 8px 9px rgba(18,1,1,0.2); border:2px solid #04befe; display:flex; align-items:center; justify-content:space-between; }
.F1 img { width:150px; float:right; }
.F2 { width:80%; background:white; padding:20px; margin:0 auto 60px auto; border-radius:20px; box-shadow:0 8px 9px rgba(18,1,1,0.2); border:2px solid #04befe; color:black; }
.F2 h1 { margin:10px 0 30px; text-decoration:underline tomato; }
.form-group { margin-bottom:20px; }
.form-group label { font-weight:bold; display:block; margin-bottom:6px; }
.form-group input, .form-group select, .form-group textarea { width:50%; padding:10px; border-radius:10px; border:2px solid #ccc; font-size:16px; transition:0.3s; }
.form-group select { width:51%; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color:#04befe; box-shadow:0 0 8px #04befe88; outline:none; }
.form-button { padding:12px; background-color:#04befe; color:white; border:none; border-radius:12px; font-size:16px; font-weight:bold; cursor:pointer; transition:background 0.3s ease; width:20%; }
.form-button:hover { background-color:#0394d4; }
#expenseSelector { margin-top:10px; width:200px; border:2px solid #04befe; border-radius:8px; padding:8px 12px; cursor:pointer; font-weight:bold; display:flex; justify-content:space-between; align-items:center; background:white; color:#04befe; font-size:16px; }
#expenseSelector:hover { background:#e6f3ff; }
.modal { display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); z-index:2000; backdrop-filter:blur(2px);}
.modal-content.glass { background:rgba(255,255,255,0.25); backdrop-filter: blur(12px) saturate(180%); -webkit-backdrop-filter: blur(12px) saturate(180%); border-radius:16px; border:1px solid rgba(255,255,255,0.3); box-shadow:0 8px 24px rgba(0,0,0,0.2); color:#fff; width:90%; max-width:400px; margin:100px auto; overflow:hidden;}
.modal-header { padding:16px; border-bottom:1px solid rgba(255,255,255,0.2); display:flex; justify-content:space-between; align-items:center; color:#fff; font-weight:bold;}
.modal-body { max-height:300px; overflow:auto; padding:12px; color:#fff;}
.modal-footer { padding:10px; display:flex; justify-content:space-between;}
.modal-footer button { border:none; padding:8px 12px; border-radius:8px; font-size:14px; cursor:pointer;}
.add-btn { background-color: rgba(40,167,69,0.9); color:white; }
.select-btn { background-color: rgba(4,190,254,0.9); color:white; }
.custom-alert { position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:#04befe; color:white; padding:25px 40px; border-radius:20px; box-shadow:0 0 15px rgba(0,0,0,0.4); font-size:20px; font-weight:bold; text-align:center; z-index:2000; opacity:0; transition:opacity 0.4s ease; }
.custom-alert.show { opacity:1; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<form class="F1">
  <div style="display:flex; flex-direction:column; gap:8px;">
    <h1>TruckMate</h1>
  </div>
  <img src="truck.png" alt="Truck Image" />
</form>

<div id="successAlert" class="custom-alert"></div>

<form class="F2" id="expenseForm">
  <h1>Expense</h1>
  <input type="hidden" name="truck_id" id="truck_id" value="<?= htmlspecialchars($selectedTruck) ?>">

  <div class="form-group">
    <label>Expense Type & Value</label>
    <div id="expenseSelector" onclick="openExpenseModal()">
      <span id="selectedExpensesText">Select expense types...</span>
      <i class="fa fa-chevron-down"></i>
    </div>
    <input type="hidden" id="selectedExpenses" name="expenses_data">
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

<div id="expenseModal" class="modal">
  <div class="modal-content glass">
    <div class="modal-header">
      <h3>Types of expense</h3>
      <span onclick="closeExpenseModal()" style="cursor:pointer;">&times;</span>
    </div>
    <div class="modal-body" id="expenseList"></div>
    <div style="padding:10px; border-top:1px solid rgba(255,255,255,0.2); font-weight:bold; color:white;">
      Total: <span id="totalAmount">0.00</span> JOD
    </div>
    <div class="modal-footer">
      <button type="button" class="add-btn" onclick="addNewExpenseType()"><i class="fa fa-plus"></i> Add New</button>
      <button type="button" class="select-btn" onclick="selectExpenses()">Select</button>
    </div>
  </div>
</div>

<script>
document.getElementById('date').addEventListener('change', function() {
  const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  const d = new Date(this.value);
  document.getElementById('day').value = days[d.getDay()] || '';
});

let expenseTypes = ["Fuel","Maintenance","Toll","Oil Change","Insurance","Other"];
function renderExpenseList() {
  const container = document.getElementById("expenseList");
  container.innerHTML = "";
  expenseTypes.forEach(type => {
    const row = document.createElement("div");
    row.style.display="flex"; row.style.alignItems="center"; row.style.marginBottom="8px";
    const chk = document.createElement("input"); chk.type="checkbox"; chk.style.marginRight="8px";
    const lbl = document.createElement("span"); lbl.textContent=type; lbl.style.flex="1";
    const val = document.createElement("input"); val.type="number"; val.min="0"; val.step="0.01"; val.style.width="80px"; val.style.marginLeft="8px"; val.disabled=true;
    chk.addEventListener("change", ()=>{ val.disabled=!chk.checked; if(!chk.checked){ val.value=""; updateTotal(); }});
    val.addEventListener("input", updateTotal);
    row.appendChild(chk); row.appendChild(lbl); row.appendChild(val); container.appendChild(row);
  });
}
function updateTotal() {
  let total=0;
  document.querySelectorAll("#expenseList div").forEach(row=>{
    const chk=row.querySelector("input[type='checkbox']");
    const val=row.querySelector("input[type='number']");
    if(chk.checked && val.value) total+=parseFloat(val.value)||0;
  });
  document.getElementById("totalAmount").textContent=total.toFixed(2);
}
function openExpenseModal(){ document.getElementById("expenseModal").style.display="block"; renderExpenseList(); updateTotal(); }
function closeExpenseModal(){ document.getElementById("expenseModal").style.display="none"; }
function addNewExpenseType(){
  const type=prompt("Enter new expense type:");
  if(type){ expenseTypes.push(type); renderExpenseList(); updateTotal(); }
}
function selectExpenses(){
  const selected=[];
  document.querySelectorAll("#expenseList div").forEach(row=>{
    const chk=row.querySelector("input[type='checkbox']");
    const lbl=row.querySelector("span");
    const val=row.querySelector("input[type='number']");
    if(chk.checked) selected.push({type:lbl.textContent, amount: val.value || 0});
  });
  document.getElementById("selectedExpenses").value=JSON.stringify(selected);
  document.getElementById("selectedExpensesText").textContent=selected.map(e=>e.type).join(", ") || "Select expense types...";
  closeExpenseModal();
}

document.getElementById("expenseForm").addEventListener("submit", function(e){
  e.preventDefault();
  const formData = new FormData(this);
  fetch("save_expense.php", { method:"POST", body: formData })
  .then(res => res.json())
  .then(data=>{
    if(data.success){
      const alertBox=document.getElementById("successAlert");
      alertBox.textContent="Expense saved successfully!";
      alertBox.classList.add("show");
      setTimeout(()=>{ alertBox.classList.remove("show"); },2000);
      this.reset();
      document.getElementById("selectedExpensesText").textContent="Select expense types...";
    } else Swal.fire("Error", data.message || "An error occurred", "error");
  }).catch(err=>Swal.fire("Error","Server error","error"));
});
</script>
</body>
</html>

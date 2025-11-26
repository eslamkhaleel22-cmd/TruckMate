<?php
session_start();
include 'connection.php';

// التحقق من اختيار الشاحنة
if (isset($_GET['id'])) {
    $truck_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($truck_id !== false) {
        $_SESSION['selected_truck'] = $truck_id;
    } else {
        header("Location: truck_select.php");
        exit();
    }
} elseif (!isset($_SESSION['selected_truck'])) {
    header("Location: truck_select.php");
    exit();
}

$truck_id = $_SESSION['selected_truck'];

// جلب بيانات الشاحنة المختارة
$stmt = $conn->prepare("SELECT brand, model FROM trucks WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $truck_id);
$stmt->execute();
$result = $stmt->get_result();
$truck = $result->fetch_assoc();
$stmt->close();
$conn->close();

include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TruckMate Home</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg,rgba(81,119,177,1),rgb(151,191,255)); margin:0; padding:40px; color:#f1f5f9; display:flex; flex-direction:column; align-items:center; }
h1 { font-size:38px; font-weight:700; margin-bottom:10px; color:#080808; }
p { font-size:18px; margin-bottom:40px; color:#94a3b8; }
.links { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; width:100%; max-width:900px; }
.link-button { background:hsl(217,32.60%,17.50%); color:#f1f5f9; padding:18px 20px; border-radius:14px; text-decoration:none; font-weight:600; font-size:18px; display:flex; align-items:center; justify-content:center; gap:10px; transition:all 0.3s ease; box-shadow:0 4px 12px rgba(0,0,0,0.2); }
.link-button:hover { background:#38bdf8; color:#0f172a; transform:translateY(-3px); box-shadow:0 6px 16px rgba(0,0,0,0.3); }
.link-button i { font-size:20px; }
.change-truck { background:#475569; }
.change-truck:hover { background:#94a3b8; color:#0f172a; }
#uploadModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; }
#uploadModal .modal-content { background:#1e293b; padding:30px; border-radius:14px; width:400px; text-align:center; color:white; }
#uploadModal button { margin-top:10px; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
#uploadModal .btn-primary { background:#38bdf8; color:#0f172a; }
#uploadModal .btn-cancel { background:#64748b; color:white; }

/* AI Chat Bot Styles */
#aiBot {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background:#38bdf8;
    color:#0f172a;
    width:60px;
    height:60px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(0,0,0,0.3);
    z-index:1000;
    font-size:28px;
    animation: float 2s infinite ease-in-out;
}
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

#aiModal {
    display:none;
    position:fixed;
    top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.7);
    justify-content:center; align-items:center;
    z-index:1001;
}

#aiModalContent {
    background:#1e293b;
    padding:20px;
    border-radius:14px;
    width:350px;
    color:#f1f5f9;
}
#aiModalContent h3 { margin:0; }
#aiChatBox { height:200px; overflow-y:auto; background:#0f172a; margin:10px 0; padding:10px; border-radius:8px; color:#f1f5f9; }
#aiModalContent input { width:100%; padding:8px; border-radius:8px; border:none; }
#aiModalContent button { margin-top:5px; width:100%; padding:8px; border:none; border-radius:8px; background:#38bdf8; color:#0f172a; font-weight:600; cursor:pointer; }
</style>
</head>
<body>

<h1><i class="fa-solid fa-truck-moving"></i> Welcome to TruckMate</h1>
<p>Selected Truck: <strong><?= htmlspecialchars($truck['brand'] . ' ' . $truck['model']) ?></strong></p>

<div class="links">
    <a href="index.php?id=<?= $truck_id ?>" class="link-button"><i class="fas fa-wallet"></i> Truck Expenses</a>
    <a href="driver_expenses.php?id=<?= $truck_id ?>" class="link-button"><i class="fas fa-user"></i> Driver Expenses</a>
    <a href="truck_details.php?id=<?= $truck_id ?>" class="link-button"><i class="fas fa-truck"></i> Truck Details</a>
    <a href="driver_details.php?id=<?= $truck_id ?>" class="link-button"><i class="fas fa-id-badge"></i> Driver Details</a>
    <a href="maintenance.php?id=<?= $truck_id ?>" class="link-button"><i class="fas fa-tools"></i> Maintenance</a>
    <a href="truck_select.php" class="link-button change-truck"><i class="fas fa-random"></i> Change Truck</a>
    <a href="#" class="link-button" onclick="openUploadModal()"><i class="fas fa-file-invoice"></i> Upload Invoice</a>
</div>

<!-- Modal رفع فاتورة -->
<div id="uploadModal">
  <div class="modal-content">
    <h2>Upload Invoice</h2>
    <input type="file" id="invoiceFile" accept="image/*" />
    <br>
    <button class="btn-primary" onclick="processInvoice()">Scan & Save</button>
    <button class="btn-cancel" onclick="closeUploadModal()">Cancel</button>
    <p id="invoiceStatus" style="margin-top:15px; font-size:14px; color:#94a3b8;"></p>
  </div>
</div>

<!-- AI Chat Bot -->
<div id="aiBot" onclick="openAIBot()" title="Chat with AI"><i class="fas fa-robot"></i></div>

<div id="aiModal">
    <div id="aiModalContent">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>TruckMate AI</h3>
            <span style="cursor:pointer;" onclick="closeAIBot()">✖</span>
        </div>
        <div id="aiChatBox"></div>
        <input type="text" id="aiInput" placeholder="Type a message..." onkeydown="if(event.key==='Enter'){sendMessage()}">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tesseract.js@2/dist/tesseract.min.js"></script>
<script>
function openUploadModal() { document.getElementById('uploadModal').style.display = 'flex'; }
function closeUploadModal() { document.getElementById('uploadModal').style.display = 'none'; }

function processInvoice() {
    let file = document.getElementById('invoiceFile').files[0];
    if (!file) { alert("Please select an invoice image"); return; }
    document.getElementById('invoiceStatus').innerText = "Reading invoice...";

    Tesseract.recognize(file, 'eng', { logger: m => console.log(m) })
    .then(({ data: { text } }) => {
        document.getElementById('invoiceStatus').innerText = "Sending to server...";
        let formData = new FormData();
        formData.append('text', text);
        formData.append('id', <?= $truck_id ?>);

        fetch("save_invoice.php", { method: "POST", body: formData })
          .then(res => res.text())
          .then(data => { document.getElementById('invoiceStatus').innerText = data; });
    });
}

// AI Chat Bot
function openAIBot() { document.getElementById('aiModal').style.display='flex'; }
function closeAIBot() { document.getElementById('aiModal').style.display='none'; }

async function sendMessage() {
    let input = document.getElementById('aiInput');
    let message = input.value.trim();
    if(!message) return;

    let chatBox = document.getElementById('aiChatBox');
    chatBox.innerHTML += `<div style="margin:5px 0;"><strong>You:</strong> ${message}</div>`;
    input.value = '';
    chatBox.scrollTop = chatBox.scrollHeight;

    // Fetch response from your server-side AI script
    try {
        let response = await fetch('ai_response.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ message })
        });
        let data = await response.json();
        chatBox.innerHTML += `<div style="margin:5px 0;"><strong>AI:</strong> ${data.reply}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
    } catch(err) {
        chatBox.innerHTML += `<div style="margin:5px 0; color:red;"><strong>AI Error:</strong> ${err}</div>`;
    }
}
</script>

</body>
</html>

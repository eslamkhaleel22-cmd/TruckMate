<?php
// invoices.php
session_start();
include 'connection.php';

// التأكد من وجود شاحنة محددة
if (!isset($_SESSION['selected_truck'])) {
    header("Location: truck_select.php");
    exit();
}

$truck_id = intval($_SESSION['selected_truck']); // الشاحنة الحالية

// جلب الفواتير للشاحنة
$sql = "SELECT raw_text, created_at, invoice_number_per_truck
        FROM invoices 
        WHERE truck_id = $truck_id
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoices - TruckMate</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@2/dist/tesseract.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #5177B1, #97BFFF); margin: 0; padding: 0; color: #1e293b; }
        .container { padding: 40px; max-width: 1000px; margin-left: 250px; }
        h1 { font-size: 32px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; }
        th { background: #1e293b; color: #f1f5f9; }
        tr:nth-child(even) { background: #e2e8f0; }
        tr:hover { background: #cbd5e1; }
        .icon { margin-right: 8px; }
        .view-text { cursor: pointer; color: #0ea5e9; }
        .view-text:hover { text-decoration: underline; }
        .delete-invoice { cursor: pointer; color: #ef4444; font-weight: bold; }
        .delete-invoice:hover { text-decoration: underline; }
        .add-invoice-btn { padding: 10px 20px; border-radius: 12px; background: #1e293b; color: #f1f5f9; font-weight: 600; font-size: 16px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.25); transition: all 0.3s ease; margin-bottom: 20px; }
        .add-invoice-btn:hover { background: #111827; transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.35); }
        #invoiceModal, #uploadModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.65); align-items:center; justify-content:center; z-index: 999; }
        #invoiceModal .modal-content, #uploadModal .modal-content { background:#1e293b; padding:30px; border-radius:16px; width:500px; max-height:80%; overflow-y:auto; text-align:left; color: #f1f5f9; box-shadow: 0 8px 24px rgba(0,0,0,0.5); }
        #invoiceModal button, #uploadModal button { margin-top:10px; padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
        #invoiceModal button { background:#38bdf8; color:#0f172a; }
        #uploadModal .btn-primary { background:#38bdf8; color:#0f172a; }
        #uploadModal .btn-cancel { background:#64748b; color:white; }
        #uploadModal input[type="file"] { padding: 8px; border-radius: 8px; border: 1px solid #334155; width: 100%; margin-bottom: 20px; background: #f1f5f9; color: #1e293b; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-file-invoice icon"></i> Invoices</h1>

    <!-- زر إضافة فاتورة -->
    <a href="#" class="add-invoice-btn" onclick="openUploadModal()">
        <i class="fas fa-plus"></i> Add Invoice
    </a>

    <table>
        <thead>
            <tr>
                <th>Date Uploaded</th>
                <th>Preview Text</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['created_at'] ?></td>
                    <td><?= substr($row['raw_text'], 0, 50) ?>...</td>
                    <td style="display:flex; gap:10px; align-items:center;">
                        <span class="view-text" onclick="openModal(`<?= htmlspecialchars(addslashes($row['raw_text'])) ?>`)">View</span>
                        <span class="delete-invoice" onclick="deleteInvoice(`<?= $row['invoice_number_per_truck'] ?>`)">&#x2716;</span>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="3">No invoices found for this truck.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal عرض النص الكامل -->
<div id="invoiceModal">
    <div class="modal-content">
        <h3>Invoice Text</h3>
        <pre id="modalText" style="white-space:pre-wrap;"></pre>
        <button onclick="closeModal()">Close</button>
    </div>
</div>

<!-- Modal إضافة فاتورة -->
<div id="uploadModal">
    <div class="modal-content">
        <h2>Upload Invoice</h2>
        <input type="file" id="invoiceFile" accept="image/*" />
        <div style="display:flex; gap:10px;">
            <button class="btn-primary" onclick="processInvoice()">Scan & Save</button>
            <button class="btn-cancel" onclick="closeUploadModal()">Cancel</button>
        </div>
        <p id="invoiceStatus" style="margin-top:15px; font-size:14px; color:#f1f5f9;"></p>
    </div>
</div>

<script>
function openModal(text) {
    document.getElementById('modalText').innerText = text;
    document.getElementById('invoiceModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('invoiceModal').style.display = 'none';
}

function openUploadModal() {
    document.getElementById('uploadModal').style.display = 'flex';
}
function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
}

function processInvoice() {
    let file = document.getElementById('invoiceFile').files[0];
    if (!file) { alert("Please select an invoice image"); return; }
    document.getElementById('invoiceStatus').innerText = "Reading invoice...";
    Tesseract.recognize(file, 'eng', { logger: info => console.log(info) })
    .then(({ data: { text } }) => {
        document.getElementById('invoiceStatus').innerText = "Sending to server...";
        fetch("save_invoice.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "text=" + encodeURIComponent(text) + "&id=<?= $truck_id ?>"
        }).then(res => res.text())
        .then(data => {
            document.getElementById('invoiceStatus').innerText = data;
            setTimeout(() => location.reload(), 1500);
        });
    });
}

function deleteInvoice(invoice_number) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You are about to delete this invoice!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`delete_invoice.php?invoice_number=${invoice_number}`, { method: 'GET' })
            .then(res => res.text())
            .then(data => location.reload());
        }
    });
}
</script>

</body>
</html>

<?php //truck_select
session_start();
include 'connection.php';

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// اختيار شاحنة
if (isset($_GET['action']) && $_GET['action'] === 'select' && isset($_GET['id'])) {
    $_SESSION['selected_truck'] = intval($_GET['id']);
    header("Location: home.php");
    exit();
}

// جلب الشاحنات الخاصة بالمستخدم فقط
$stmt = $conn->prepare("
    SELECT id, brand, model
    FROM trucks
    WHERE user_id = ?
    ORDER BY id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$trucks = [];
while ($row = $result->fetch_assoc()) {
    $trucks[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Select a Truck</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg,rgb(242,244,247),rgb(151,191,255)); margin:0; padding:40px 20px; display:flex; flex-direction:column; align-items:center; color:#374151; min-height:100vh; }
h1 { margin-bottom:40px; font-weight:700; font-size:2.6rem; color:#1f2937; text-align:center; }
.cards { display:flex; flex-wrap:wrap; gap:24px; max-width:900px; width:100%; justify-content:center; }
.truck-card { background:#f9fafb; color:#374151; width:240px; padding:20px 18px; border-radius:16px; box-shadow:0 6px 14px rgba(0,0,0,0.07); text-align:center; text-decoration:none; font-weight:600; font-size:18px; transition:0.25s; cursor:pointer; position:relative; }
.truck-card:hover { background:#dbeafe; color:#38bdf8; transform:translateY(-4px); box-shadow:0 8px 22px rgba(30,64,175,0.25); }
.truck-icon { font-size:38px; margin-bottom:14px; color:#38bdf8; }
.truck-name { margin-bottom:6px; font-weight:700; font-size:20px; text-transform:capitalize; }
.add-truck { background:#2563eb; color:#f9fafb; font-size:48px; width:72px; height:72px; border-radius:50%; line-height:72px; text-align:center; margin:50px auto 0; cursor:pointer; box-shadow:0 8px 18px rgba(37,99,235,0.3); transition:0.3s; user-select:none; }
.add-truck:hover { background:#1e40af; box-shadow:0 12px 28px rgba(30,64,175,0.5); }
.input-popup { display:none; margin-top:30px; background:#f9fafb; padding:25px 30px; border-radius:16px; box-shadow:0 12px 36px rgba(0,0,0,0.07); width:350px; color:#374151; }
.input-popup input { padding:14px 12px; width:100%; font-size:16px; border-radius:10px; border:1.5px solid #d1d5db; margin:12px 0; }
.input-popup input:focus { border-color:#2563eb; outline:none; }
.input-popup button { padding:14px 0; width:100%; background:#38bdf8; color:#f9fafb; border:none; border-radius:10px; cursor:pointer; font-weight:700; font-size:18px; margin-top:15px; }
.input-popup button:hover { background:#1e40af; }
@media(max-width:600px){.cards{gap:18px}.truck-card{width:90%}.input-popup{width:90%;padding:20px}}
.delete-btn{position:absolute; top:10px; right:10px; background:none; border:none; color:#ef4444; cursor:pointer; font-size:18px;}
</style>
</head>
<body>

<h1><i class="fa-solid fa-truck-moving"></i> Select a Truck</h1>

<?php if (empty($trucks)): ?>
    <p>No trucks registered.</p>
<?php else: ?>
<div class="cards">
    <?php foreach ($trucks as $truck): ?>
        <div class="truck-card" data-id="<?= $truck['id'] ?>">
            <a href="?action=select&id=<?= $truck['id'] ?>" style="text-decoration:none; color:inherit;">
                <i class="fa-solid fa-truck-front truck-icon"></i>
                <div class="truck-name"><?= htmlspecialchars($truck['brand'] . ' ' . $truck['model']) ?></div>
            </a>
            <button class="delete-btn"><i class="fa-solid fa-trash"></i></button>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="add-truck" onclick="showInput()">+</div>

<div class="input-popup" id="inputPopup">
    <form method="POST" action="add_truck.php">
        <input type="text" name="brand" placeholder="Brand" required />
        <input type="text" name="model" placeholder="Model" required />
        <button type="submit">Add Truck</button>
    </form>
</div>

<script>
function showInput() { document.getElementById('inputPopup').style.display='block'; }

// حذف شاحنة بدون إعادة تحميل
document.querySelectorAll('.delete-btn').forEach(btn=>{
    btn.addEventListener('click', function(e){
        e.stopPropagation(); e.preventDefault();
        if(!confirm('Are you sure you want to delete this truck?')) return;
        const card=this.closest('.truck-card');
        const truckId=card.dataset.id;
        fetch('delete_truck.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'id='+encodeURIComponent(truckId)
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success) card.remove();
            else alert('Error: '+data.message);
        })
        .catch(()=>alert('Request failed'));
    });
});
</script>

</body>
</html>

<?php
// sidebar.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'connection.php';

// جلب بيانات الشاحنة إذا تم تحديدها
$truckName = '';
if (isset($_SESSION['selected_truck'])) {
    $truck_id = $_SESSION['selected_truck'];
    $stmt = $conn->prepare("SELECT brand, model FROM trucks WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $truck_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $truckName = $row['brand'] . ' ' . $row['model'];
    }
    $stmt->close();
}
$conn->close();
?>

<div class="sidebar" id="sidebar">
  <!-- Logo -->
  <div class="logo">
    <svg width="35" height="35" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="rgb(4, 191, 254)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="1" y="3" width="15" height="13" />
      <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
      <circle cx="5.5" cy="19.5" r="2.5" />
      <circle cx="18.5" cy="19.5" r="2.5" />
    </svg>
    <span class="title">Truck Manager</span>
  </div>

  <!-- Display Selected Truck -->
  <?php if($truckName): ?>
    <div class="selected-truck"><?= htmlspecialchars($truckName) ?></div>
  <?php endif; ?>

  <!-- Main links -->
  <a href="home.php"><i class="fas fa-home icon"></i><span class="text">Home</span></a>
  <div class="sidebar-section">
    <a href="#"><i class="fas fa-wallet icon"></i><span class="text">Financials</span></a>
    <div class="submenu">
      <a href="expenses.php"><i class="fas fa-truck icon"></i><span class="text">Expenses</span></a>
      <a href="revenues.php"><i class="fas fa-chart-bar icon"></i><span class="text">Revenues</span></a>
      <a href="incomes.php"><i class="fas fa-dollar-sign icon"></i><span class="text">Incomes</span></a>
    </div>
  </div>
  <a href="maintenance.php"><i class="fas fa-tools icon"></i><span class="text">Maintenance</span></a>
  <a href="analytics.php"><i class="fas fa-chart-line icon"></i><span class="text">Analytics</span></a>
  <a href="documents.php"><i class="fas fa-file-alt icon"></i><span class="text">Documents</span></a>
  <a href="invoices.php"><i class="fas fa-file-invoice icon"></i><span class="text">Invoices</span></a>
  <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt icon"></i><span class="text">Logout</span></a>

</div>

<style>
/* Sidebar container */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 70px;
  height: 100%;
  background: rgba(20, 25, 38, 0.95);
  backdrop-filter: blur(8px);
  box-shadow: 4px 0 15px rgba(0,0,0,0.3);
  transition: width 0.3s ease;
  overflow-x: hidden;
  padding-top: 20px;
  z-index: 1000;
  border-top-right-radius: 20px;
  border-bottom-right-radius: 20px;
}

.sidebar:hover {
  width: 230px;
}

/* Logo */
.logo {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-bottom: 15px;
  padding: 0 10px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.sidebar:hover .logo {
  opacity: 1;
}

.logo svg {
  display: block;
  stroke: #04befe;
  width: 35px;
  height: 35px;
  transform: scaleX(-1);
}

.logo .title {
  color: #ffffff;
  font-size: 18px;
  font-weight: bold;
  white-space: nowrap;
}

/* Selected Truck Display */
.selected-truck {
  color: #04befe;
  font-weight: bold;
  font-size: 14px;
  padding: 8px 20px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Sidebar links */
.sidebar a {
  display: flex;
  align-items: center;
  color: #b0b8c1;
  text-decoration: none;
  padding: 12px 20px;
  font-size: 16px;
  white-space: nowrap;
  transition: background 0.3s, padding-left 0.3s, color 0.3s;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}

.sidebar a:hover {
  background: rgba(255, 255, 255, 0.1);
  padding-left: 30px;
  color: #04befe;
}

.sidebar .icon {
  margin-right: 15px;
  font-size: 18px;
  width: 20px;
  text-align: center;
  color: #ffffff;
  transition: color 0.3s;
}

.sidebar a:hover .icon {
  color: #04befe;
}

.sidebar .text {
  display: none;
}

.sidebar:hover .text {
  display: inline;
}

/* Submenu for Financials */
.sidebar-section .submenu {
  display: none;
  flex-direction: column;
  padding-left: 20px;
}

.sidebar-section:hover .submenu {
  display: flex;
}

.sidebar-section .submenu a {
  padding: 8px 0;
  font-size: 15px;
  color: #b0b8c1;
  border-bottom: none;
}

.sidebar-section .submenu a:hover {
  color: #04befe;
  padding-left: 10px;
}
.logout-btn {
  position: absolute;
  bottom: 20px; /* المسافة من أسفل الشريط */
  left: 0;
  width: 100%;
  display: flex;
  align-items: center;
  color: #b0b8c1;
  text-decoration: none;
  padding: 12px 20px;
  font-size: 16px;
  white-space: nowrap;
  transition: background 0.3s, padding-left 0.3s, color 0.3s;
}

.logout-btn:hover {
  background: rgba(255, 0, 0, 0.2);
  padding-left: 30px;
  color: #ff4c4c;
}

.logout-btn .icon {
  margin-right: 15px;
  font-size: 18px;
  width: 20px;
  text-align: center;
  color: #ffffff;
  transition: color 0.3s;
}

.logout-btn:hover .icon {
  color: #ff4c4c;
}

</style>

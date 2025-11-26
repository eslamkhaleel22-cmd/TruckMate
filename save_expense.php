<?php
header('Content-Type: application/json');
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$truck_id = $_POST['truck_id'] ?? '';
$date = $_POST['date'] ?? '';
$day = $_POST['day'] ?? '';
$notes = $_POST['notes'] ?? '';
$expenses_data = $_POST['expenses_data'] ?? '';

if(!$user_id || !$truck_id || !$date || !$expenses_data){
    echo json_encode(['success'=>false,'message'=>'Missing required fields']);
    exit;
}

$expenses = json_decode($expenses_data,true);
if(!$expenses || !is_array($expenses)){
    echo json_encode(['success'=>false,'message'=>'Invalid expense data']);
    exit;
}

try{
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, truck_id, type, amount, date, day, notes) VALUES (?,?,?,?,?,?,?)");
    foreach($expenses as $exp){
        $stmt->execute([$user_id,$truck_id,$exp['type'],$exp['amount'],$date,$day,$notes]);
    }
    echo json_encode(['success'=>true]);
}catch(PDOException $e){
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
?>

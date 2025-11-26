<?php
header('Content-Type: application/json');
require 'config.php';

$action = $_GET['action'] ?? '';

$data = json_decode(file_get_contents('php://input'), true);

switch($action){
    case 'list_all':
        $incomes = $pdo->query("SELECT * FROM incomes")->fetchAll(PDO::FETCH_ASSOC);
        $expenses = $pdo->query("SELECT * FROM expenses")->fetchAll(PDO::FETCH_ASSOC);
        $fixed = $pdo->query("SELECT * FROM fixed_expenses")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success'=>true,'incomes'=>$incomes,'expenses'=>$expenses,'fixed'=>$fixed]);
        break;

    case 'add_income':
        $amount = $data['amount'] ?? 0;
       $date = $data['date'] ?? date('Y-m-d');
$stmt = $pdo->prepare("INSERT INTO incomes (amount, date) VALUES (?, ?)");
$stmt->execute([$amount, $date]);

        echo json_encode(['success'=>true]);
        break;

    case 'add_expense':
        $amount = $data['amount'] ?? 0;
        $type = $data['type'] ?? '';
$date = $data['date'] ?? date('Y-m-d');
$stmt = $pdo->prepare("INSERT INTO expenses (type, amount, date) VALUES (?,?,?)");
$stmt->execute([$type, $amount, $date]);

        echo json_encode(['success'=>true]);
        break;

    case 'add_fixed':
        $amount = $data['amount'] ?? 0;
        $type = $data['type'] ?? '';
        $date = $data['date'] ?? date('Y-m-d');
        $stmt = $pdo->prepare("INSERT INTO fixed_expenses (type, amount, paid, date) VALUES (?,?,0,?)");
        $stmt->execute([$type,$amount,$date]);
        echo json_encode(['success'=>true]);
        break;

    case 'delete':
        $id = $data['id'] ?? 0;
        $type = $data['type'] ?? '';
        if($type=='income') $stmt = $pdo->prepare("DELETE FROM incomes WHERE id=?");
        elseif($type=='expense') $stmt = $pdo->prepare("DELETE FROM expenses WHERE id=?");
        elseif($type=='fixed') $stmt = $pdo->prepare("DELETE FROM fixed_expenses WHERE id=?");
        else { echo json_encode(['success'=>false,'error'=>'Invalid type']); exit; }
        $stmt->execute([$id]);
        echo json_encode(['success'=>true]);
        break;

    case 'toggle_paid':
        $id = $data['id'] ?? 0;
        $stmt = $pdo->prepare("UPDATE fixed_expenses SET paid = NOT paid WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['success'=>true]);
        break;

    default:
        echo json_encode(['success'=>false,'error'=>'Invalid action']);
        break;
}

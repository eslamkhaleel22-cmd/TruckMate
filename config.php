<?php
$dbHost = 'localhost';
$dbName = 'budget_app'; // اسم قاعدة البيانات
$dbUser = 'root';
$dbPass = ''; // عادة فارغ في XAMPP

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    echo json_encode(['success'=>false,'error'=>'Database connection failed']);
    exit;
}

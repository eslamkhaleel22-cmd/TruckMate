<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'connection.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = trim($_POST['manufacturer']);
    $model = trim($_POST['model']);
    $truck_name = trim($_POST['truck_name']);

    if ($brand && $model && $truck_name) {
        $user_id = $_SESSION['user_id'];

        // تحقق إذا كان المستخدم لديه شاحنة بنفس الاسم
        $stmt_check = $conn->prepare("SELECT COUNT(*) FROM trucks WHERE truck_name = ? AND user_id = ?");
        $stmt_check->bind_param("si", $truck_name, $user_id);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();

        if ($count > 0) {
            $error = "You already have a truck with this name. Please choose another name.";
        } else {
            // إضافة شاحنة جديدة
            $stmt = $conn->prepare("INSERT INTO trucks (user_id, brand, model, truck_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $user_id, $brand, $model, $truck_name);

            if ($stmt->execute()) {
                header("Location: home.php");
                exit;
            } else {
                $error = "An error occurred while registering the truck.";
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register First Truck - TruckMate</title>
    <style>
        body {
            background: linear-gradient(135deg, #1b6ca8, #021a24);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #fff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            width: 420px;
            text-align: center;
            animation: fadeIn 0.6s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-container h2 {
            margin-bottom: 25px;
            color: #1b6ca8;
            font-weight: 600;
        }
        .input-group {
            margin: 18px 0;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }
        .input-group input {
            width: 100%; 
            padding: 10px 12px;
            padding-left: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .input-group input:focus {
            border-color: #1b6ca8;
            box-shadow: 0 0 5px rgba(27,108,168,0.4);
        }
        .buttons {
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .buttons > div {
            display: flex;
            justify-content: space-between;
        }
        button {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .cancel-btn {
            background-color: #f5f5f5;
            color: #333;
            border: 2px solid #333;
        }
        .cancel-btn:hover {
            background-color: #333;
            color: #fff;
        }
        .register-btn {
            background-color: #1b6ca8;
            color: #fff;
        }
        .register-btn:hover {
            background-color: #14507c;
        }
        .already-have-btn {
            background: none;
            border: none;
            color: #1b6ca8;
            cursor: pointer;
            font-size: 14px;
            text-decoration: underline;
        }
        .already-have-btn:hover {
            color: #14507c;
        }
        .message {
            margin-top: 10px;
            font-weight: 600;
            color: red;
        }
    </style>
</head>
<body>
    <form action="first_truck.php" method="POST" class="form-container">
        <h2>Register Your First Truck</h2>

        <?php if ($error): ?>
            <p class="message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="input-group">
            <label>Manufacturer</label>
            <input type="text" name="manufacturer" placeholder="Mercedes" required>
        </div>

        <div class="input-group">
            <label>Model</label>
            <input type="text" name="model" placeholder="Actros 1845" required>
        </div>

        <div class="input-group">
            <label>Truck Name</label>
            <input type="text" name="truck_name" placeholder="My First Truck" required>
        </div>

        <div class="buttons">
            <div>
                <button type="button" class="cancel-btn" onclick="window.location.href='dashboard.php'">Cancel</button>
                <button type="submit" class="register-btn">Register</button>
            </div>
            
        </div>
    </form>
</body>
</html>

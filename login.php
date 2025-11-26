<?php  
session_start();
include 'connection.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password_hash'])) {
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $row['id'];

                // فحص إذا المستخدم عنده شاحنات
                $check_trucks = $conn->prepare("SELECT COUNT(*) as cnt FROM trucks WHERE user_id = ?");
                $check_trucks->bind_param("i", $row['id']);
                $check_trucks->execute();
                $truck_result = $check_trucks->get_result()->fetch_assoc();

                if ($truck_result['cnt'] > 0) {
                    header("Location: truck_select.php");
                } else {
                    header("Location: first_truck.php");
                }
                exit;
            } else {
                $error = "Incorrect username or password!";
            }
        } else {
            $error = "Incorrect username or password!";
        }
        $stmt->close();
    } elseif (isset($_POST['register'])) {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = "All fields are required!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email address!";
        } else {
            // التأكد من أن اسم المستخدم فريد فقط
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Username already exists!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

                if ($stmt_insert->execute()) {
                    $success = "Account created successfully! You can now log in.";
                    $_POST = [];
                } else {
                    $error = "An error occurred during registration. Please try again.";
                }
                $stmt_insert->close();
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - TruckMate</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
/* نفس التنسيقات القديمة */
* {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
  font-family: "Poppins", sans-serif;
}
@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
body {
  background: linear-gradient(270deg, #d2dce0ff, #1d5e81ff, #053c55ff);
  background-size: 600% 600%;
  animation: gradientMove 15s ease infinite;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  overflow: hidden;
}
.container {
  position: relative;
  width: 100%;
  max-width: 900px;
  height: 550px;
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  overflow: hidden;
  display: flex;
}
.forms-container {
  width: 50%;
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 2rem;
}
form {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 80%;
  max-width: 300px;
  text-align: center;
  transition: opacity 0.5s ease-in-out;
}
form h2 { margin-bottom: 20px; color: #1b6ca8; }
.input-field { position: relative; margin: 15px 0; }
.input-field i { position: absolute; top: 50%; left: 10px; transform: translateY(-50%); color: #1b6ca8; }
.input-field input {
  width: 100%; padding: 12px 40px; border: 2px solid #cce7ff;
  border-radius: 30px; outline: none; font-size: 14px;
  background: #f8fcff; transition: 0.3s;
}
.input-field input:focus { border-color: #3bbef5; background: #fff; }
.btn {
  margin-top: 15px; width: 100%; padding: 12px; border: none; border-radius: 30px;
  background: linear-gradient(135deg, #1b6ca8, #021a24ff);
  color: #fff; font-weight: 600; cursor: pointer; transition: 0.3s;
}
.btn:hover { background: #3bbef5; }
.panels-container {
  width: 50%; background: linear-gradient(135deg, #1b6ca8, #021a24ff);
  color: #fff; display: flex; justify-content: center; align-items: center;
  text-align: center; padding: 2rem;
}
.panel h3 { font-size: 24px; margin-bottom: 15px; }
.panel p { font-size: 14px; margin-bottom: 20px; }
.panel button {
  padding: 10px 20px; border: 2px solid #fff; border-radius: 25px;
  background: transparent; color: #fff; font-weight: 600; cursor: pointer;
  transition: 0.3s;
}
.panel button:hover { background: #fff; color: #1b6ca8; }
.sign-in-form { opacity: 1; pointer-events: all; }
.sign-up-form { opacity: 0; pointer-events: none; }
.container.sign-up-mode .sign-in-form { opacity: 0; pointer-events: none; }
.container.sign-up-mode .sign-up-form { opacity: 1; pointer-events: all; }
</style>
</head>
<body>
  <div class="container <?php echo isset($_POST['register']) ? 'sign-up-mode' : ''; ?>">
    <div class="forms-container">
      <div class="signin-signup">
        <!-- Login Form -->
        <form action="" method="POST" class="sign-in-form">
          <h2>Login</h2>
          <?php if ($error && isset($_POST['login'])): ?>
            <p style="color:red;"><?php echo $error; ?></p>
          <?php endif; ?>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required 
              value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <input type="submit" name="login" value="Login" class="btn solid" />
        </form>

        <!-- Register Form -->
        <form action="" method="POST" class="sign-up-form">
          <h2>Sign Up</h2>
          <?php if ($error && isset($_POST['register'])): ?>
            <p style="color:red;"><?php echo $error; ?></p>
          <?php elseif ($success): ?>
            <p style="color:green;"><?php echo $success; ?></p>
          <?php endif; ?>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required />
          </div>
          <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <input type="submit" name="register" value="Sign Up" class="btn" />
        </form>
      </div>
    </div>

    <!-- Panels -->
    <div class="panels-container">
      <div class="panel">
        <h3 id="panel-title">New here?</h3>
        <p id="panel-text">Sign up and join us today!</p>
        <button id="toggle-btn">Sign Up</button>
      </div>
    </div>
  </div>

  <script>
    const container = document.querySelector(".container");
    const toggleBtn = document.querySelector("#toggle-btn");
    const panelTitle = document.querySelector("#panel-title");
    const panelText = document.querySelector("#panel-text");

    toggleBtn.addEventListener("click", () => {
      container.classList.toggle("sign-up-mode");
      if (container.classList.contains("sign-up-mode")) {
        panelTitle.innerText = "Already have an account?";
        panelText.innerText = "Login to continue your journey!";
        toggleBtn.innerText = "Login";
      } else {
        panelTitle.innerText = "New here?";
        panelText.innerText = "Sign up and join us today!";
        toggleBtn.innerText = "Sign Up";
      }
    });
  </script>
</body>
</html>

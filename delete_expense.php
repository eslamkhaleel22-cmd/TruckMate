<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "truckmate";

$conn = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
  $id = intval($_POST["id"]);
  $sql = "DELETE FROM expenses WHERE id = $id";
  if ($conn->query($sql) === TRUE) {
    echo "success";
  } else {
    echo "error";
  }
}

$conn->close();
?>

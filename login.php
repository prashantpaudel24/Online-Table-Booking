<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $username;
      echo "<script>alert('Login successful!'); window.location='book.html';</script>";
    } else {
      echo "<script>alert('Incorrect password!'); window.location='login.html';</script>";
    }
  } else {
    echo "<script>alert('User not found!'); window.location='login.html';</script>";
  }
}
$conn->close();
?>

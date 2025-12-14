<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // encrypted

  $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
  
  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Signup successful! Redirecting to login...'); window.location='login.html';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
$conn->close();
?>

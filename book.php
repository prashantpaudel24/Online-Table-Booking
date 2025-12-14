<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $guests = $_POST['guests'];

  $sql = "INSERT INTO bookings (fullname, email, date, time, guests)
          VALUES ('$name', '$email', '$date', '$time', '$guests')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking confirmed!'); window.location='index.html';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
$conn->close();
?>



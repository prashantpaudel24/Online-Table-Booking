<?php
include 'config.php';

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $sql = "DELETE FROM bookings WHERE id = $id";
  
  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking deleted successfully!'); window.location='admin.php';</script>";
  } else {
    echo "Error deleting record: " . $conn->error;
  }
}
$conn->close();
?>

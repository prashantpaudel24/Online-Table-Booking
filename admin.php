<?php
include 'config.php';

// Fetch bookings
$sql = "SELECT * FROM bookings ORDER BY id ASC"; // ascending for serial order
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel | Online Booking System</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background: #f1f3f6;
    }

    .admin-container {
      width: 90%;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #007bff;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 12px;
      text-align: center;
    }

    th {
      background: #007bff;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    .btn-delete {
      background: #dc3545;
      color: white;
      padding: 6px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .btn-delete:hover {
      background: #bb2d3b;
    }

    .logout {
      display: block;
      text-align: right;
      margin-bottom: 15px;
    }

    .logout a {
      text-decoration: none;
      color: #dc3545;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <div class="admin-container">
    <div class="logout">
      <a href="index.html">← Back to Website</a>
    </div>

    <h2> All Bookings</h2>

    <?php
    if ($result->num_rows > 0) {
      echo "<table>";
      echo "<tr>
              <th>S.N.</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Date</th>
              <th>Time</th>
              <th>Guests</th>
              <th>Action</th>
            </tr>";

      $sn = 1; // serial number counter

      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>$sn</td>
                <td>{$row['fullname']}</td>
                <td>{$row['email']}</td>
                <td>{$row['date']}</td>
                <td>{$row['time']}</td>
                <td>{$row['guests']}</td>
                <td><a href='delbook.php?id={$row['id']}'><button class='btn-delete'>Delete</button></a></td>
              </tr>";
        $sn++; // increment serial number
      }

      echo "</table>";
    } else {
      echo "<p style='text-align:center;'>No bookings found.</p>";
    }

    $conn->close();
    ?>
  </div>

</body>
</html>

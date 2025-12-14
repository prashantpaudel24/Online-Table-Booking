<?php
include 'config.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Registered Users</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body { background: #f1f3f6; }
    .container { width: 80%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 12px; text-align: center; }
    th { background: #007bff; color: white; }
  </style>
</head>
<body>
  <div class="container">
    <h2 style="text-align:center;">👥 Registered Users</h2>
    <?php
    if ($result->num_rows > 0) {
      echo "<table>
              <tr><th>ID</th><th>Username</th><th>Email</th></tr>";
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
              </tr>";
      }
      echo "</table>";
    } else {
      echo "<p style='text-align:center;'>No users found.</p>";
    }
    $conn->close();
    ?>
  </div>
</body>
</html>

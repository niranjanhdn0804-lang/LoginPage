<?php
// view_users.php
// Simple viewer for the `users` table in MySQL.
// Configure the credentials below for your local MySQL server.

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // set your MySQL root password if any
$DB_NAME = 'user_db';

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>View users</title>
    <style>table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:6px}</style>
  </head>
  <body>
    <h1>Users (from MySQL)</h1>
    <?php
    // Connect
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($mysqli->connect_errno) {
      echo '<p style="color:red">Failed to connect to MySQL: ' . htmlspecialchars($mysqli->connect_error) . '</p>';
      echo '<p>Check credentials in <code>view_users.php</code> and ensure the database exists (run <code>database.sql</code>).</p>';
      exit;
    }

    $sql = 'SELECT id, username, email FROM users ORDER BY id ASC';
    if ($result = $mysqli->query($sql)) {
      if ($result->num_rows === 0) {
        echo '<p>No users found in the `users` table.</p>';
      } else {
        echo "<table><thead><tr><th>ID</th><th>Username</th><th>Email</th></tr></thead><tbody>";
        while ($row = $result->fetch_assoc()) {
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['id']) . '</td>';
          echo '<td>' . htmlspecialchars($row['username']) . '</td>';
          echo '<td>' . htmlspecialchars($row['email']) . '</td>';
          echo '</tr>';
        }
        echo '</tbody></table>';
      }
      $result->free();
    } else {
      echo '<p style="color:red">Query error: ' . htmlspecialchars($mysqli->error) . '</p>';
    }

    $mysqli->close();
    ?>

    <hr>
    <p>Notes:</p>
    <ul>
      <li>If you haven't created the database yet, run your <code>database.sql</code> script in MySQL.</li>
      <li>To import on Windows (example): <code>mysql -u root -p &lt; database.sql</code></li>
      <li>Start PHP's built-in server from the project folder and open this page: <code>php -S localhost:8000</code></li>
    </ul>
  </body>
</html>

<?php
// 1) DB Connection (mysqli)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "test";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = null;
$error  = "";
$search = "";

if (isset($_POST["search"])) {
    $search = trim($_POST["username"]);

    // 2) Prepared Statement (prevents SQL Injection)
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SQL Injection Assignment 3</title>
</head>
<body>
  <h2>Search User</h2>

  <form method="post">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($search); ?>" required>
    <button type="submit" name="search">Search</button>
  </form>

  <hr>

  <?php if ($result !== null): ?>
      <h3>Result:</h3>
      <?php if ($result->num_rows > 0): ?>
          <table border="1" cellpadding="8">
              <tr>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Password</th>
              </tr>
              <?php while ($row = $result->fetch_assoc()): ?>
                  <tr>
                      <td><?php echo htmlspecialchars($row["id"]); ?></td>
                      <td><?php echo htmlspecialchars($row["username"]); ?></td>
                      <td><?php echo htmlspecialchars($row["password"]); ?></td>
                  </tr>
              <?php endwhile; ?>
          </table>
      <?php else: ?>
          <p>No user found.</p>
      <?php endif; ?>
  <?php endif; ?>

</body>
</html>

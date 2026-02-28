<?php
require_once 'config.php';

echo "<h2>Database Diagnostics</h2>";

if (!$conn) {
    echo "<p style='color:red'>Connection Failed: " . mysqli_connect_error() . "</p>";
    exit;
}

echo "<p style='color:green'>Connected to Database: " . DB_NAME . "</p>";

// 1. Check Table Structure
$res = mysqli_query($conn, "DESCRIBE users");
echo "<h3>Users Table Structure:</h3><table border='1'><tr><th>Field</th><th>Type</th></tr>";
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
}
echo "</table>";

// 2. Check Data
$res = mysqli_query($conn, "SELECT user_id, username, role, LENGTH(password) as pass_len FROM users");
echo "<h3>Users in Database:</h3><table border='1'><tr><th>ID</th><th>Username</th><th>Role</th><th>Pass Length</th></tr>";
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr><td>{$row['user_id']}</td><td>{$row['username']}</td><td>{$row['role']}</td><td>{$row['pass_len']}</td></tr>";
}
echo "</table>";

echo "<h3>Test Password Setup</h3>";
$test_pass = 'admin123';
$new_hash = password_hash($test_pass, PASSWORD_DEFAULT);
echo "<p>Generated Test Hash for 'admin123': <code>$new_hash</code> (Length: " . strlen($new_hash) . ")</p>";

if (mysqli_query($conn, "UPDATE users SET password = '$new_hash' WHERE username = 'admin'")) {
    echo "<p style='color:green'>Updated 'admin' password to 'admin123' successfully.</p>";
}
else {
    echo "<p style='color:red'>Update failed: " . mysqli_error($conn) . "</p>";
}

echo "<p><a href='../index.php'>Go to Login</a></p>";
?>

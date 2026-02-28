<?php
require_once 'config.php';

echo "<h2>SmartBiz User Setup</h2>";

$users = [
    ['full_name' => 'System Admin', 'username' => 'admin', 'email' => 'admin@smartbiz.rw', 'password' => 'admin123', 'role' => 'ADMIN'],
    ['full_name' => 'Staff Cashier', 'username' => 'cashier', 'email' => 'cashier@smartbiz.rw', 'password' => 'cash123', 'role' => 'CASHIER']
];

foreach ($users as $u) {
    $hashed = password_hash($u['password'], PASSWORD_DEFAULT);

    // Check if user exists
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE username = '{$u['username']}'");

    if (mysqli_num_rows($check) > 0) {
        $sql = "UPDATE users SET password = '$hashed', role = '{$u['role']}' WHERE username = '{$u['username']}'";
        $action = "Updated";
    }
    else {
        $sql = "INSERT INTO users (full_name, username, email, password, role) VALUES ('{$u['full_name']}', '{$u['username']}', '{$u['email']}', '$hashed', '{$u['role']}')";
        $action = "Created";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green'>[OK] $action user: <b>{$u['username']}</b> (Password: {$u['password']})</p>";
    }
    else {
        echo "<p style='color:red'>[ERROR] Failed to $action user {$u['username']}: " . mysqli_error($conn) . "</p>";
    }
}

echo "<p>Done! You can now login at <a href='../index.php'>index.php</a>. <b>DELETE THIS FILE AFTER USE.</b></p>";
?>

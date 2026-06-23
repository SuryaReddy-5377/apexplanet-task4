<?php
require_once 'config/database.php';

// Delete existing admin
mysqli_query($conn, "DELETE FROM users WHERE email = 'admin@bookstore.com'");

// Insert new admin with correct password
$stmt = mysqli_prepare($conn, "INSERT INTO users (first_name, last_name, email, password, role_id, profile_pic) VALUES (?, ?, ?, ?, ?, ?)");
$password = password_hash('Admin@123', PASSWORD_DEFAULT);
$role_id = 1;
$profile_pic = 'default.png';

mysqli_stmt_bind_param($stmt, "ssssis", $first_name, $last_name, $email, $password, $role_id, $profile_pic);

$first_name = 'Admin';
$last_name = 'BookVerse';
$email = 'admin@bookstore.com';

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Admin user created successfully!<br>";
    echo "📧 Email: admin@bookstore.com<br>";
    echo "🔑 Password: Admin@123<br>";
    echo "<br><a href='login.php' class='btn btn-primary'>Go to Login</a>";
} else {
    echo "❌ Failed: " . mysqli_error($conn);
}
?>
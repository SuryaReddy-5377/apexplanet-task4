<?php
// Disable error display
error_reporting(0);

// Connect to database
$conn = mysqli_connect('localhost', 'root', '', 'bookstore_db');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Simple password: admin123
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Delete old admin
mysqli_query($conn, "DELETE FROM users WHERE email = 'admin@bookstore.com'");

// Insert new admin
$sql = "INSERT INTO users (first_name, last_name, email, password, role_id, profile_pic) 
        VALUES ('Admin', 'BookVerse', 'admin@bookstore.com', '$hashed_password', 1, 'default.png')";

if (mysqli_query($conn, $sql)) {
    echo "✅ ADMIN CREATED SUCCESSFULLY!<br><br>";
    echo "📧 Email: <strong>admin@bookstore.com</strong><br>";
    echo "🔑 Password: <strong>admin123</strong><br><br>";
    echo "<a href='login.php' style='display:inline-block; padding:10px 20px; background:#6C3CE1; color:white; text-decoration:none; border-radius:8px;'>Go to Login</a>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
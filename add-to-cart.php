<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please login to add items to cart!';
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

if ($book_id <= 0) {
    $_SESSION['error'] = 'Invalid book!';
    header('Location: index.php');
    exit();
}

// Check if book exists and has stock
$stmt = mysqli_prepare($conn, "SELECT id, title, stock FROM books WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$book) {
    $_SESSION['error'] = 'Book not found!';
    header('Location: index.php');
    exit();
}

if ($book['stock'] <= 0) {
    $_SESSION['error'] = 'Sorry, this book is out of stock!';
    header('Location: book-details.php?id=' . $book_id);
    exit();
}

// Check if already in cart
$stmt = mysqli_prepare($conn, "SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cart_item = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($cart_item) {
    // Check if adding more would exceed stock
    $new_quantity = $cart_item['quantity'] + 1;
    if ($new_quantity > $book['stock']) {
        $_SESSION['error'] = 'Cannot add more. Only ' . $book['stock'] . ' available in stock!';
        header('Location: book-details.php?id=' . $book_id);
        exit();
    }
    
    // Update quantity
    $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_quantity, $cart_item['id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    $_SESSION['success'] = 'Cart updated! ' . htmlspecialchars($book['title']) . ' quantity increased.';
} else {
    // Add to cart
    $stmt = mysqli_prepare($conn, "INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, 1)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    $_SESSION['success'] = 'Added to cart: ' . htmlspecialchars($book['title']);
}

header('Location: cart.php');
exit();
?>
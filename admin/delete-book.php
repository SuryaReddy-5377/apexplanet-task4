<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

$book_id = intval($_GET['id'] ?? 0);
if ($book_id <= 0) {
    redirect('books.php');
}

// Get book image to delete
$stmt = mysqli_prepare($conn, "SELECT image FROM books WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// Delete book
$stmt = mysqli_prepare($conn, "DELETE FROM books WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Delete image if not default
if ($book && $book['image'] && $book['image'] !== 'default-book.jpg') {
    $image_path = '../assets/uploads/books/' . $book['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

$_SESSION['success'] = 'Book deleted successfully!';
redirect('books.php');
?>
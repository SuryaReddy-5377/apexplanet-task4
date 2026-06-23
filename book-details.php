<?php
$page_title = 'Book Details';
require_once 'config/database.php';
require_once 'includes/header.php';

$book_id = intval($_GET['id'] ?? 0);
if ($book_id <= 0) {
    redirect('index.php');
}

// Get book details
$stmt = mysqli_prepare($conn, "
    SELECT b.*, c.name as category_name 
    FROM books b 
    LEFT JOIN categories c ON b.category_id = c.id 
    WHERE b.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$book) {
    redirect('index.php');
}

// Get related books
$stmt = mysqli_prepare($conn, "
    SELECT * FROM books 
    WHERE category_id = ? AND id != ? 
    ORDER BY created_at DESC LIMIT 4
");
mysqli_stmt_bind_param($stmt, "ii", $book['category_id'], $book_id);
mysqli_stmt_execute($stmt);
$related_books = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<div class="row" data-aos="fade-up">
    <!-- Book Image -->
    <div class="col-lg-4">
        <div class="card form-card">
            <div class="card-body p-4 text-center">
                <img src="assets/uploads/books/<?php echo $book['image'] ?? 'default-book.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     style="width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px;">
                
                <div class="mt-3">
                    <?php if ($book['stock'] > 0): ?>
                        <span class="badge bg-success">In Stock (<?php echo $book['stock']; ?> available)</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Out of Stock</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Book Info -->
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-body p-4">
                <h1 class="fw-bold welcome-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="text-muted">
                    <i class="fas fa-user me-2"></i>by <?php echo htmlspecialchars($book['author']); ?>
                </p>
                
                <div class="mb-3">
                    <span class="badge bg-primary"><?php echo htmlspecialchars($book['category_name']); ?></span>
                    <span class="ms-2">
                        <i class="fas fa-star text-warning"></i> 
                        <?php echo number_format($book['rating'] ?? 0, 1); ?> / 5
                    </span>
                </div>
                
                <h3 class="fw-bold text-primary">₹<?php echo number_format($book['price'], 2); ?></h3>
                
                <div class="mt-3">
                    <h6 class="fw-bold">Description</h6>
                    <p><?php echo nl2br(htmlspecialchars($book['description'] ?? 'No description available.')); ?></p>
                </div>
                
                <div class="mt-4">
                    <?php if ($book['stock'] > 0): ?>
                        <?php if (isLoggedIn()): ?>
                            <a href="add-to-cart.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-times me-2"></i>Out of Stock
                        </button>
                    <?php endif; ?>
                    
                    <a href="index.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Books -->
<?php if (mysqli_num_rows($related_books) > 0): ?>
<div class="row mt-4" data-aos="fade-up">
    <div class="col-12">
        <h3 class="fw-bold"><i class="fas fa-book me-2"></i>Related Books</h3>
        <div class="row g-4">
            <?php while ($related = mysqli_fetch_assoc($related_books)): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="book-card">
                    <div class="book-image">
                        <img src="assets/uploads/books/<?php echo $related['image'] ?? 'default-book.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($related['title']); ?>">
                    </div>
                    <div class="book-body">
                        <h5 class="book-title">
                            <a href="book-details.php?id=<?php echo $related['id']; ?>">
                                <?php echo htmlspecialchars($related['title']); ?>
                            </a>
                        </h5>
                        <p class="book-author">by <?php echo htmlspecialchars($related['author']); ?></p>
                        <span class="book-price">₹<?php echo number_format($related['price'], 2); ?></span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
<?php
$page_title = 'Home';
require_once 'config/database.php';
require_once 'includes/header.php';

// Get filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? intval($_GET['category']) : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Build query
$where = "WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $where .= " AND (title LIKE ? OR author LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if ($category > 0) {
    $where .= " AND category_id = ?";
    $params[] = $category;
    $types .= "i";
}

$order = "ORDER BY created_at DESC";
if ($sort === 'price_low') {
    $order = "ORDER BY price ASC";
} elseif ($sort === 'price_high') {
    $order = "ORDER BY price DESC";
} elseif ($sort === 'popular') {
    $order = "ORDER BY rating DESC";
}

// Get books
$query = "SELECT b.*, c.name as category_name FROM books b 
          LEFT JOIN categories c ON b.category_id = c.id 
          $where $order";
$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$books_result = mysqli_stmt_get_result($stmt);

// Get categories for filter
$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<!-- Hero Banner -->
<section class="hero-banner" data-aos="fade-up">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="hero-title">Discover Your Next <span class="gradient-text">Great Read</span></h1>
                <p class="hero-text">Explore thousands of books across all genres. Find your next adventure today.</p>
                <a href="#books-section" class="btn btn-glow">
                    <i class="fas fa-book-open me-2"></i>Browse Books
                </a>
            </div>
            <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
                <div class="hero-image">
                    <i class="fas fa-book-open floating-icon"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Books Section -->
<section id="books-section" class="books-section" data-aos="fade-up">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-book me-2"></i>Our Collection
            </h2>
            <div class="section-filters">
                <select class="form-select" onchange="window.location.href=this.value">
                    <option value="index.php">Sort by: Newest</option>
                    <option value="index.php?sort=price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="index.php?sort=price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="index.php?sort=popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                </select>
            </div>
        </div>

        <!-- Category Filters -->
        <div class="category-filters mb-4">
            <a href="index.php" class="category-filter <?php echo $category == 0 ? 'active' : ''; ?>">All</a>
            <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                <a href="index.php?category=<?php echo $cat['id']; ?>" 
                   class="category-filter <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>

        <?php if ($search): ?>
            <div class="search-result-info">
                <p>Showing results for: <strong>"<?php echo htmlspecialchars($search); ?>"</strong></p>
            </div>
        <?php endif; ?>

        <!-- Books Grid -->
        <div class="row g-4">
            <?php if (mysqli_num_rows($books_result) > 0): ?>
                <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="book-card">
                        <div class="book-image">
                            <img src="assets/uploads/books/<?php echo $book['image'] ?? 'default-book.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php if ($book['stock'] <= 0): ?>
                                <span class="book-status out-of-stock">Out of Stock</span>
                            <?php endif; ?>
                            <?php if ($book['rating'] >= 4.5): ?>
                                <span class="book-badge best-seller">Best Seller</span>
                            <?php endif; ?>
                        </div>
                        <div class="book-body">
                            <h5 class="book-title">
                                <a href="book-details.php?id=<?php echo $book['id']; ?>">
                                    <?php echo htmlspecialchars($book['title']); ?>
                                </a>
                            </h5>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                            <div class="book-meta">
                                <span class="book-price">₹<?php echo number_format($book['price'], 2); ?></span>
                                <span class="book-rating">
                                    <i class="fas fa-star"></i> <?php echo number_format($book['rating'] ?? 0, 1); ?>
                                </span>
                            </div>
                            <div class="book-actions">
                                <?php if ($book['stock'] > 0): ?>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="add-to-cart.php?book_id=<?php echo $book['id']; ?>" class="btn btn-add-cart btn-sm">
                                            <i class="fas fa-shopping-cart me-1"></i> Add
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-add-cart btn-sm">
                                            <i class="fas fa-shopping-cart me-1"></i> Add
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Out of Stock</button>
                                <?php endif; ?>
                                <a href="book-details.php?id=<?php echo $book['id']; ?>" class="btn btn-view btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="empty-state py-5">
                        <i class="fas fa-book-open" style="font-size: 4rem; color: var(--text-muted);"></i>
                        <h3 class="mt-3">No Books Found</h3>
                        <p class="text-muted">Try adjusting your search or filters.</p>
                        <a href="index.php" class="btn btn-primary">View All Books</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
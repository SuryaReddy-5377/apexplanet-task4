<?php
$page_title = 'Add Book';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

$error = '';
$success = '';

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $rating = floatval($_POST['rating'] ?? 0);
    
    if (empty($title) || empty($author) || empty($price) || $stock < 0) {
        $error = 'Please fill in all required fields!';
    } else {
        // Handle image upload
        $image = 'default-book.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $file = $_FILES['image'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($file_ext, $allowed)) {
                $error = 'Invalid image format! Allowed: JPG, PNG, GIF, WEBP';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $error = 'Image size too large! Max 5MB.';
            } else {
                $image = 'book_' . time() . '.' . $file_ext;
                $upload_path = '../assets/uploads/books/' . $image;
                
                if (!is_dir('../assets/uploads/books')) {
                    mkdir('../assets/uploads/books', 0777, true);
                }
                
                if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $error = 'Failed to upload image!';
                    $image = 'default-book.jpg';
                }
            }
        }
        
        if (empty($error)) {
            $stmt = mysqli_prepare($conn, "
                INSERT INTO books (title, author, description, price, stock, category_id, image, rating) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            mysqli_stmt_bind_param($stmt, "sssdisdi", $title, $author, $description, $price, $stock, $category_id, $image, $rating);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Book added successfully!';
            } else {
                $error = 'Failed to add book. Please try again.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<div class="row justify-content-center" data-aos="fade-up">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="fw-bold welcome-title">
                    <i class="fas fa-plus me-2"></i>Add New Book
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Book Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rating</label>
                                <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author *</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Price (₹) *</label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Stock *</label>
                                <input type="number" name="stock" class="form-control" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Book Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Max: 5MB | Allowed: JPG, PNG, GIF, WEBP</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="fas fa-save me-2"></i>Add Book
                    </button>
                </form>
                
                <p class="text-center mt-3">
                    <a href="books.php"><i class="fas fa-arrow-left me-1"></i>Back to Books</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
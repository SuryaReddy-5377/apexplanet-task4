<?php
$page_title = 'Manage Books';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

$query = "SELECT b.*, c.name as category_name FROM books b 
          LEFT JOIN categories c ON b.category_id = c.id 
          ORDER BY b.created_at DESC";
$books = mysqli_query($conn, $query);
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>

<div class="admin-page-header" data-aos="fade-up">
    <div>
        <h2><i class="fas fa-book me-2"></i>Manage Books</h2>
        <p>Add, edit, or remove books from the store</p>
    </div>
    <a href="add-book.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Book
    </a>
</div>

<div class="row mb-3" data-aos="fade-up">
    <div class="col-md-4">
        <input type="text" id="bookSearch" class="form-control" placeholder="🔍 Search books...">
    </div>
    <div class="col-md-3">
        <select id="categoryFilter" class="form-select">
            <option value="">All Categories</option>
            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo htmlspecialchars($cat['name']); ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
</div>

<div class="card form-card" data-aos="fade-up">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table" id="booksTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($books) > 0): ?>
                        <?php while ($book = mysqli_fetch_assoc($books)): ?>
                        <tr>
                            <td><strong>#<?php echo $book['id']; ?></strong></td>
                            <td>
                                <img src="../assets/uploads/books/<?php echo $book['image'] ?? 'default-book.jpg'; ?>" 
                                     class="user-avatar" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                            <td>₹<?php echo number_format($book['price'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $book['stock'] < 10 ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $book['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit-book.php?id=<?php echo $book['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete-book.php?id=<?php echo $book['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this book?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No books found. Add your first book!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bookSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const table = document.getElementById('booksTable');
    
    function filterBooks() {
        const search = searchInput.value.toLowerCase();
        const category = categoryFilter.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let show = true;
            
            if (search && cells[2]) {
                const title = cells[2].textContent.toLowerCase();
                const author = cells[3]?.textContent.toLowerCase() || '';
                show = title.includes(search) || author.includes(search);
            }
            
            if (show && category && cells[4]) {
                const rowCategory = cells[4].textContent.toLowerCase();
                show = rowCategory === category;
            }
            
            rows[i].style.display = show ? '' : 'none';
        }
    }
    
    searchInput.addEventListener('keyup', filterBooks);
    categoryFilter.addEventListener('change', filterBooks);
});
</script>

<?php require_once '../includes/footer.php'; ?>
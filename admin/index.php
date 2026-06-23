<?php
$page_title = 'Admin Dashboard';
require_once '../config/database.php';
require_once 'admin-header.php';

// Check if logged in and admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get statistics
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$book_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'"))['total'] ?? 0;

// Order status counts
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"))['count'];
$processing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'processing'"))['count'];
$shipped = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'shipped'"))['count'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'delivered'"))['count'];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'cancelled'"))['count'];

// Recent orders
$recent_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$low_stock = mysqli_query($conn, "SELECT * FROM books WHERE stock < 10 ORDER BY stock ASC LIMIT 5");
?>

<div class="admin-page-header">
    <div>
        <h2><i class="fas fa-crown me-2"></i>Admin Dashboard</h2>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4">
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <h3><?php echo $user_count; ?></h3>
            <small>Total Users</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat">
            <div class="stat-icon"><i class="fas fa-book"></i></div>
            <h3><?php echo $book_count; ?></h3>
            <small>Total Books</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <h3><?php echo $order_count; ?></h3>
            <small>Total Orders</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat">
            <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
            <h3>₹<?php echo number_format($revenue, 2); ?></h3>
            <small>Total Revenue</small>
        </div>
    </div>
</div>

<!-- Order Status -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2"></i>Order Status</h5>
                <div class="row g-3">
                    <div class="col-md-2 col-4">
                        <div class="status-box bg-warning">
                            <h4><?php echo $pending; ?></h4>
                            <small>Pending</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-4">
                        <div class="status-box bg-info">
                            <h4><?php echo $processing; ?></h4>
                            <small>Processing</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-4">
                        <div class="status-box bg-primary">
                            <h4><?php echo $shipped; ?></h4>
                            <small>Shipped</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-4">
                        <div class="status-box bg-success">
                            <h4><?php echo $delivered; ?></h4>
                            <small>Delivered</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-4">
                        <div class="status-box bg-danger">
                            <h4><?php echo $cancelled; ?></h4>
                            <small>Cancelled</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Low Stock -->
<div class="row mt-4">
    <div class="col-lg-7">
        <div class="card form-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold"><i class="fas fa-clock me-2"></i>Recent Orders</h5>
                    <a href="orders.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="table-responsive mt-3">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['order_number']; ?></strong></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo $order['status'] === 'delivered' ? 'bg-success' : ($order['status'] === 'cancelled' ? 'bg-danger' : 'bg-warning'); ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No orders yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card form-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock</h5>
                    <a href="books.php" class="btn btn-warning btn-sm">Manage</a>
                </div>
                <?php if (mysqli_num_rows($low_stock) > 0): ?>
                    <div class="mt-3">
                        <?php while ($book = mysqli_fetch_assoc($low_stock)): ?>
                        <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                            <span><?php echo htmlspecialchars($book['title']); ?></span>
                            <span class="badge bg-danger"><?php echo $book['stock']; ?> left</span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mt-3">✅ All books have sufficient stock!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                <div class="d-flex flex-wrap gap-3">
                    <a href="books.php" class="btn btn-primary">
                        <i class="fas fa-book me-2"></i>Manage Books
                    </a>
                    <a href="users.php" class="btn btn-success">
                        <i class="fas fa-users me-2"></i>Manage Users
                    </a>
                    <a href="orders.php" class="btn btn-info text-white">
                        <i class="fas fa-shopping-bag me-2"></i>Manage Orders
                    </a>
                    <a href="analytics.php" class="btn btn-warning">
                        <i class="fas fa-chart-line me-2"></i>Analytics
                    </a>
                    <a href="add-book.php" class="btn btn-secondary">
                        <i class="fas fa-plus me-2"></i>Add New Book
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'admin-footer.php'; ?>
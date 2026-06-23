<?php
$page_title = 'Dashboard';
require_once 'config/database.php';
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// Get order count
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$order_count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
mysqli_stmt_close($stmt);

// Get cart count
$stmt = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$cart_count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'] ?? 0;
mysqli_stmt_close($stmt);

// Get recent orders
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$recent_orders = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-5">
                <!-- Welcome Section -->
                <div class="welcome-section text-center">
                    <div class="welcome-icon">
                        <i class="fas fa-hand-wave"></i>
                    </div>
                    <h1 class="display-4 fw-bold welcome-title">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
                    <p class="lead text-muted">Your BookVerse Dashboard</p>
                    <p>
                        <span class="badge <?php echo $_SESSION['role'] === 'admin' ? 'bg-danger' : 'bg-success'; ?>" style="font-size: 1rem; padding: 8px 20px;">
                            <i class="fas fa-user-tag me-2"></i><?php echo ucfirst($_SESSION['role']); ?>
                        </span>
                    </p>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4 mt-3">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h3><?php echo $cart_count; ?></h3>
                            <small class="text-muted" style="font-size: 1rem;">Items in Cart</small>
                            <div class="mt-3">
                                <a href="cart.php" class="btn btn-primary btn-sm px-4 py-2">
                                    <i class="fas fa-eye me-1"></i>View Cart
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <h3><?php echo $order_count; ?></h3>
                            <small class="text-muted" style="font-size: 1rem;">Total Orders</small>
                            <div class="mt-3">
                                <a href="orders.php" class="btn btn-primary btn-sm px-4 py-2">
                                    <i class="fas fa-eye me-1"></i>View Orders
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3><?php echo htmlspecialchars($_SESSION['first_name']); ?></h3>
                            <small class="text-muted" style="font-size: 1rem;">Your Profile</small>
                            <div class="mt-3">
                                <a href="profile.php" class="btn btn-primary btn-sm px-4 py-2">
                                    <i class="fas fa-eye me-1"></i>View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                <div class="mt-5">
                    <h4 class="fw-bold">
                        <i class="fas fa-clock me-2"></i>Recent Orders
                    </h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['order_number']; ?></strong></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $order['status'] === 'delivered' ? 'bg-success' : 
                                                ($order['status'] === 'cancelled' ? 'bg-danger' : 'bg-warning'); 
                                        ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Quick Actions -->
                <div class="mt-4 action-buttons">
                    <a href="profile.php" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-user me-2"></i>My Profile
                    </a>
                    <a href="cart.php" class="btn btn-success btn-lg px-5">
                        <i class="fas fa-shopping-cart me-2"></i>View Cart
                    </a>
                    <a href="orders.php" class="btn btn-info btn-lg px-5 text-white">
                        <i class="fas fa-shopping-bag me-2"></i>All Orders
                    </a>
                    <a href="index.php" class="btn btn-secondary btn-lg px-5">
                        <i class="fas fa-book me-2"></i>Browse Books
                    </a>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="admin/index.php" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-crown me-2"></i>Admin Panel
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
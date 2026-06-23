<?php
$page_title = 'My Orders';
require_once 'config/database.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get all orders
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="fw-bold welcome-title">
                    <i class="fas fa-shopping-bag me-2"></i>My Orders
                </h2>
                
                <?php if (mysqli_num_rows($orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['order_number']; ?></strong></td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $order['status'] === 'delivered' ? 'bg-success' : 
                                                ($order['status'] === 'cancelled' ? 'bg-danger' : 'bg-warning'); 
                                        ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state text-center py-5">
                        <i class="fas fa-shopping-bag" style="font-size: 4rem; color: var(--text-muted);"></i>
                        <h3 class="mt-3">No Orders Yet</h3>
                        <p class="text-muted">Start shopping to see your orders here!</p>
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-book me-2"></i>Browse Books
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
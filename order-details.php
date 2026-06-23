<?php
$page_title = 'Order Details';
require_once 'config/database.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = intval($_GET['id'] ?? 0);
if ($order_id <= 0) {
    redirect('orders.php');
}

$user_id = $_SESSION['user_id'];

// Get order
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$order) {
    redirect('orders.php');
}

// Get order items
$stmt = mysqli_prepare($conn, "
    SELECT oi.*, b.title, b.author, b.image 
    FROM order_items oi 
    JOIN books b ON oi.book_id = b.id 
    WHERE oi.order_id = ?
");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<div class="row" data-aos="fade-up">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="fw-bold welcome-title">
                            <i class="fas fa-shopping-bag me-2"></i>Order Details
                        </h2>
                        <p class="text-muted">Order #<?php echo $order['order_number']; ?></p>
                    </div>
                    <span class="badge <?php 
                        echo $order['status'] === 'delivered' ? 'bg-success' : 
                            ($order['status'] === 'cancelled' ? 'bg-danger' : 'bg-warning'); 
                    ?>" style="font-size: 1rem; padding: 8px 16px;">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                
                <hr>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Order Date</h6>
                        <p><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Payment Method</h6>
                        <p><?php echo ucfirst($order['payment_method'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold">Shipping Address</h6>
                    <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                </div>
                
                <h6 class="fw-bold">Items</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($items)): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="assets/uploads/books/<?php echo $item['image'] ?? 'default-book.jpg'; ?>" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                        <div class="ms-3">
                                            <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <small class="text-muted">by <?php echo htmlspecialchars($item['author']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total</strong></td>
                                <td><strong>₹<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card form-card">
            <div class="card-body p-4">
                <h5 class="fw-bold"><i class="fas fa-info-circle me-2"></i>Order Status</h5>
                
                <div class="order-status-timeline">
                    <div class="status-step <?php echo in_array($order['status'], ['pending', 'processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                        <i class="fas fa-clock"></i>
                        <span>Order Placed</span>
                    </div>
                    <div class="status-step <?php echo in_array($order['status'], ['processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                        <i class="fas fa-cogs"></i>
                        <span>Processing</span>
                    </div>
                    <div class="status-step <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'completed' : ''; ?>">
                        <i class="fas fa-truck"></i>
                        <span>Shipped</span>
                    </div>
                    <div class="status-step <?php echo $order['status'] === 'delivered' ? 'completed' : ''; ?>">
                        <i class="fas fa-check-circle"></i>
                        <span>Delivered</span>
                    </div>
                </div>
                
                <hr>
                
                <a href="orders.php" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
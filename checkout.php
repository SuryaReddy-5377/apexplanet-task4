<?php
$page_title = 'Checkout';
require_once 'config/database.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user = getUser($user_id);

// Get cart items
$cart_items = getCartItems($user_id);
$total = getCartTotal($user_id);
$item_count = getCartCount($user_id);

if ($item_count == 0) {
    redirect('cart.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $payment_method = $_POST['payment_method'];
    
    if (empty($address) || empty($phone)) {
        $error = 'Please fill in all required fields!';
    } else {
        // Generate order number
        $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert order
            $status = 'pending';
            $stmt = mysqli_prepare($conn, "
                INSERT INTO orders (user_id, order_number, total_amount, status, shipping_address, payment_method) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            mysqli_stmt_bind_param($stmt, "isdsss", $user_id, $order_number, $total, $status, $address, $payment_method);
            mysqli_stmt_execute($stmt);
            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            
            // Insert order items & update stock
            $cart_query = "SELECT c.*, b.price FROM cart c JOIN books b ON c.book_id = b.id WHERE c.user_id = ?";
            $stmt = mysqli_prepare($conn, $cart_query);
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $items = mysqli_stmt_get_result($stmt);
            
            while ($item = mysqli_fetch_assoc($items)) {
                // Insert order item
                $stmt2 = mysqli_prepare($conn, "INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt2, "iiid", $order_id, $item['book_id'], $item['quantity'], $item['price']);
                mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);
                
                // Update stock
                $stmt2 = mysqli_prepare($conn, "UPDATE books SET stock = stock - ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt2, "ii", $item['quantity'], $item['book_id']);
                mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);
            }
            mysqli_stmt_close($stmt);
            
            // Clear cart
            $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            mysqli_commit($conn);
            
            $_SESSION['success'] = 'Order placed successfully! Order #' . $order_number;
            redirect('order-details.php?id=' . $order_id);
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = 'Failed to place order. Please try again.';
        }
    }
}
?>

<div class="row" data-aos="fade-up">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="fw-bold welcome-title">
                    <i class="fas fa-credit-card me-2"></i>Checkout
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" 
                               value="<?php echo htmlspecialchars($_SESSION['email']); ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                               placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Shipping Address *</label>
                        <textarea name="address" class="form-control" rows="4" 
                                  placeholder="Enter your shipping address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method</label>
                        <div class="payment-options">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                                <label class="form-check-label" for="cod">
                                    <i class="fas fa-money-bill-wave me-2"></i>Cash on Delivery
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="card" id="card">
                                <label class="form-check-label" for="card">
                                    <i class="fas fa-credit-card me-2"></i>Credit/Debit Card
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="upi" id="upi">
                                <label class="form-check-label" for="upi">
                                    <i class="fas fa-mobile-alt me-2"></i>UPI
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="fas fa-check-circle me-2"></i>Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card form-card">
            <div class="card-body p-4">
                <h5 class="fw-bold"><i class="fas fa-shopping-cart me-2"></i>Order Summary</h5>
                <hr>
                
                <?php 
                mysqli_data_seek($cart_items, 0);
                while ($item = mysqli_fetch_assoc($cart_items)): 
                ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?php echo htmlspecialchars($item['title']); ?> × <?php echo $item['quantity']; ?></span>
                    <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endwhile; ?>
                
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>₹<?php echo number_format($total, 2); ?></span>
                </div>
                
                <div class="mt-3">
                    <a href="cart.php" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
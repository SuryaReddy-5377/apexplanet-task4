<?php
$page_title = 'Shopping Cart';
require_once 'config/database.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle remove item
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    redirect('cart.php');
}

// Handle update quantity - FIXED
if (isset($_POST['update_cart']) && isset($_POST['cart_id']) && isset($_POST['quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($quantity > 0 && $quantity <= 99) {
        $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $quantity, $cart_id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    // Use JavaScript redirect to avoid header issues
    echo '<script>window.location.href="cart.php";</script>';
    exit();
}

// Get cart items
$cart_items = getCartItems($user_id);
$total = getCartTotal($user_id);
$item_count = getCartCount($user_id);
?>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="fw-bold welcome-title">
                    <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                </h2>
                
                <?php if (mysqli_num_rows($cart_items) > 0): ?>
                    <div class="table-responsive">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = mysqli_fetch_assoc($cart_items)): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="cart-product">
                                            <img src="assets/uploads/books/<?php echo $item['image'] ?? 'default-book.jpg'; ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                            <div>
                                                <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                                                <small class="text-muted">by <?php echo htmlspecialchars($item['author']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <form method="POST" action="" class="d-flex align-items-center gap-2">
                                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                   min="1" max="99" class="form-control form-control-sm" style="width: 70px;">
                                            <button type="submit" name="update_cart" class="btn btn-primary btn-sm">
                                                <i class="fas fa-sync"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td>₹<?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Remove this item from cart?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                        <a href="checkout.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    </div>
                <?php else: ?>
                    <div class="empty-state text-center py-5">
                        <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--text-muted);"></i>
                        <h3 class="mt-3">Your Cart is Empty</h3>
                        <p class="text-muted">Browse our collection and add some amazing books!</p>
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
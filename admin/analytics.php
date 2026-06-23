<?php
$page_title = 'Analytics';
require_once '../config/database.php';
require_once '../includes/header.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

// Get monthly orders data
$monthly_orders = mysqli_query($conn, "
    SELECT DATE_FORMAT(created_at, '%b') as month, 
           COUNT(*) as orders, 
           SUM(total_amount) as revenue 
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY MONTH(created_at) 
    ORDER BY created_at ASC
");

// Get top selling books
$top_books = mysqli_query($conn, "
    SELECT b.title, b.author, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
    FROM order_items oi
    JOIN books b ON oi.book_id = b.id
    GROUP BY oi.book_id
    ORDER BY total_sold DESC
    LIMIT 5
");

// Get user growth
$user_growth = mysqli_query($conn, "
    SELECT DATE_FORMAT(created_at, '%b') as month, COUNT(*) as new_users
    FROM users
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY MONTH(created_at)
    ORDER BY created_at ASC
");
?>

<div class="row" data-aos="fade-up">
    <div class="col-12">
        <div class="card form-card">
            <div class="card-body p-4">
                <h2 class="fw-bold welcome-title">
                    <i class="fas fa-chart-line me-2"></i>Analytics Dashboard
                </h2>
                
                <!-- Monthly Stats -->
                <h5 class="mt-4 fw-bold"><i class="fas fa-calendar me-2"></i>Monthly Performance</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                                <th>New Users</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $months = [];
                            while ($row = mysqli_fetch_assoc($monthly_orders)) {
                                $months[$row['month']] = ['orders' => $row['orders'], 'revenue' => $row['revenue']];
                            }
                            
                            $users = [];
                            while ($row = mysqli_fetch_assoc($user_growth)) {
                                $users[$row['month']] = $row['new_users'];
                            }
                            
                            $all_months = array_unique(array_merge(array_keys($months), array_keys($users)));
                            sort($all_months);
                            
                            foreach ($all_months as $month):
                            ?>
                            <tr>
                                <td><strong><?php echo $month; ?></strong></td>
                                <td><?php echo $months[$month]['orders'] ?? 0; ?></td>
                                <td>₹<?php echo number_format($months[$month]['revenue'] ?? 0, 2); ?></td>
                                <td><?php echo $users[$month] ?? 0; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Top Selling Books -->
                <h5 class="mt-4 fw-bold"><i class="fas fa-trophy me-2"></i>Top Selling Books</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Units Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rank = 1;
                            while ($book = mysqli_fetch_assoc($top_books)): 
                            ?>
                            <tr>
                                <td>
                                    <?php if ($rank == 1): ?>
                                        <span class="badge bg-warning">🥇</span>
                                    <?php elseif ($rank == 2): ?>
                                        <span class="badge bg-secondary">🥈</span>
                                    <?php elseif ($rank == 3): ?>
                                        <span class="badge bg-danger">🥉</span>
                                    <?php else: ?>
                                        <span class="badge bg-dark">#<?php echo $rank; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><strong><?php echo $book['total_sold']; ?></strong></td>
                                <td>₹<?php echo number_format($book['revenue'], 2); ?></td>
                            </tr>
                            <?php 
                            $rank++;
                            endwhile; 
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Quick Stats Summary -->
                <div class="row mt-4">
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                            <h3><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count']; ?></h3>
                            <small>Total Users</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-book"></i></div>
                            <h3><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count']; ?></h3>
                            <small>Total Books</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                            <h3><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count']; ?></h3>
                            <small>Total Orders</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                            <h3>₹<?php echo number_format(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'"))['total'] ?? 0, 2); ?></h3>
                            <small>Total Revenue</small>
                        </div>
                    </div>
                </div>
                
                <p class="text-center text-muted mt-4">
                    <i class="fas fa-info-circle me-1"></i>
                    Analytics updated in real-time
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<?php 
include 'includes/db_config.php'; 
include 'includes/header.php'; 

// Soo saar wadarta guud ee lacagta iibka (Completed only)
$stats = $conn->query("SELECT SUM(total_price) as total_revenue, COUNT(id) as total_count FROM orders WHERE status = 'Completed'")->fetch_assoc();
$total_revenue = $stats['total_revenue'] ?? 0;
$total_orders = $stats['total_count'] ?? 0;
?>

<style>
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .status-badge { font-size: 0.75rem; font-weight: 600; padding: 6px 12px; }
    .card-stat { border-left: 4px solid #ffc107 !important; }
    
    @media print {
        .no-print { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        .card { border: 1px solid #eee !important; box-shadow: none !important; }
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="fw-bold text-dark mb-1 text-uppercase" style="letter-spacing: 1px;">Sales History</h3>
            <p class="text-muted small mb-0">Taariikhda iyo diiwaanka dhamaan iibka la dhamaystiray</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-white border shadow-sm rounded-pill px-4 fw-bold" onclick="window.print()">
                <i class="fas fa-print me-2 text-primary"></i>Print Report
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4 no-print">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white card-stat">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-soft-success rounded-circle me-3">
                        <i class="fas fa-hand-holding-usd fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL SALES</h6>
                        <h3 class="fw-bold mb-0 text-dark">$<?php echo number_format($total_revenue, 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white card-stat">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-soft-primary rounded-circle me-3">
                        <i class="fas fa-receipt fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL ORDERS</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?php echo $total_orders; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted">ORDER ID</th>
                        <th class="py-3 text-muted">DATE & TIME</th>
                        <th class="py-3 text-muted">CUSTOMER</th>
                        <th class="py-3 text-muted">FOOD ITEM</th>
                        <th class="py-3 text-muted">AMOUNT PAID</th>
                        <th class="text-center py-3 text-muted">STATUS</th>
                    </tr>
                </thead>
                <tbody id="salesHistoryTable">
                    <?php
                    // SQL isku xiraya orders iyo menu si loo helo magaca cuntada
                    $sql = "SELECT o.*, m.name as food_name 
                            FROM orders o 
                            LEFT JOIN menu m ON o.menu_id = m.id 
                            WHERE o.status = 'Completed' 
                            ORDER BY o.id DESC";
                    
                    $get_history = $conn->query($sql);

                    if ($get_history->num_rows > 0):
                        while($row = $get_history->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="ps-4 text-muted fw-bold">#ORD-<?php echo $row['id']; ?></td>
                        <td><?php echo date('M d, Y | h:i A', strtotime($row['created_at'] ?? 'now')); ?></td>
                        <td><span class="fw-bold"><?php echo htmlspecialchars($row['customer_name']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['food_name'] ?? 'N/A'); ?></td>
                        <td><span class="text-dark fw-bold">$<?php echo number_format($row['total_price'], 2); ?></span></td>
                        <td class="text-center">
                            <span class="status-badge badge rounded-pill bg-soft-success">
                                <i class="fas fa-check-circle me-1"></i> Completed
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Ma jiro wax iib ah oo la diiwaangeliyey.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
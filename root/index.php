<?php 
include 'includes/db_config.php'; 
include 'includes/header.php'; 

/** * SECURITY CHECK:
 * Hubi in qofka uu yahay Admin (Case-insensitive check)
 */
$current_role = $_SESSION['role'] ?? '';

// Waxaan u oggolaanaynaa haddii uu yahay 'Admin' ama 'admin'
if (strtolower($current_role) !== 'admin') {
    echo "
    <div class='container mt-5 text-center'>
        <div class='card border-0 shadow-sm p-5 rounded-4'>
            <i class='fas fa-user-lock fa-4x text-danger mb-4 opacity-50'></i>
            <h2 class='fw-bold'>Access Denied!</h2>
            <p class='text-muted'>Xogtan waxaa loo oggolyahay kaliya Maamulka (Admin). Doorkaaga hadda waa: <b>$current_role</b></p>
            <hr class='my-4'>
            <a href='orders_live.php' class='btn btn-danger rounded-pill px-5'>Go to Live Orders</a>
        </div>
    </div>";
    include 'includes/footer.php';
    exit(); 
}

// 1. Xogta Sales & Revenue
$sales_query = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='Completed'");
$total_revenue = $sales_query->fetch_assoc()['total'] ?? 0;

$orders_count = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Completed'");
$total_orders = $orders_count->fetch_assoc()['total'] ?? 0;

// 2. Xogta Menu-ga
$menu_count = $conn->query("SELECT COUNT(*) as total FROM menu WHERE status='Available'");
$total_menu = $menu_count->fetch_assoc()['total'] ?? 0;

// 3. Xogta Users-ka
$user_count_query = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $user_count_query->fetch_assoc()['total'] ?? 0;
?>

<style>
    .stat-card { border: none; transition: all 0.3s ease; position: relative; overflow: hidden; border-radius: 20px !important; }
    .stat-card:hover { transform: translateY(-7px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
    .stat-card i.ghost-icon { position: absolute; right: -15px; bottom: -15px; font-size: 5rem; opacity: 0.07; transform: rotate(-15deg); }
    .main-value { font-size: 2.2rem; font-weight: 800; color: #1a1a1a; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-0">Admin Dashboard</h2>
            <p class="text-muted small">Kusoo dhawaada maamulka guud ee nidaamka</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-white text-dark shadow-sm p-3 rounded-pill border">
                <i class="far fa-calendar-alt text-warning me-2"></i> <?php echo date('D, d M Y'); ?>
            </span>
            <a href="logout.php" class="btn btn-outline-danger shadow-sm rounded-pill px-4 fw-bold">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card p-4 bg-white shadow-sm border-start border-success border-5">
                <h6 class="text-muted small fw-bold text-uppercase">Total Revenue</h6>
                <h2 class="main-value mb-0">$<?php echo number_format($total_revenue, 2); ?></h2>
                <i class="fas fa-wallet ghost-icon text-success"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-4 bg-white shadow-sm border-start border-primary border-5">
                <h6 class="text-muted small fw-bold text-uppercase">Total Orders</h6>
                <h2 class="main-value mb-0"><?php echo $total_orders; ?></h2>
                <i class="fas fa-shopping-basket ghost-icon text-primary"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-4 bg-white shadow-sm border-start border-warning border-5">
                <h6 class="text-muted small fw-bold text-uppercase">Available Menu</h6>
                <h2 class="main-value mb-0"><?php echo $total_menu; ?></h2>
                <i class="fas fa-utensils ghost-icon text-warning"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-4 bg-white shadow-sm border-start border-info border-5">
                <h6 class="text-muted small fw-bold text-uppercase">System Users</h6>
                <h2 class="main-value mb-0"><?php echo $total_users; ?></h2>
                <i class="fas fa-users-cog ghost-icon text-info"></i>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 py-4 px-4">
                    <h5 class="fw-bold mb-0">Sales Analytics</h5>
                </div>
                <div class="card-body px-4">
                    <canvas id="salesChart" height="150"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-transparent border-0 py-4 px-4">
                    <h5 class="fw-bold mb-0">Team Members</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <tbody>
                                <?php
                                $get_users = $conn->query("SELECT username, role FROM users ORDER BY id DESC LIMIT 5");
                                while($u = $get_users->fetch_assoc()):
                                ?>
                                <tr class="border-transparent">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3 bg-light text-dark fw-bold border" style="width:45px; height:45px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                                <?= strtoupper(substr($u['username'],0,1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0"><?= $u['username'] ?></div>
                                                <small class="text-muted" style="font-size: 0.75rem;"><?= $u['role'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge rounded-pill <?= $u['role']=='Admin'?'bg-primary':'bg-warning text-dark' ?>" style="font-size: 0.65rem;">
                                            <?= $u['role'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales ($)',
                data: [300, 450, 400, 600, 550, 800, 950],
                borderColor: '#FFC107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { display: false }, x: { grid: { display: false } } }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
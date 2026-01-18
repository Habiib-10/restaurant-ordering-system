<?php 
include 'includes/db_config.php'; 
include 'includes/header.php'; 

/** * HUBINTA ROLE-KA:
 * Haddii variable-ka uusan ka imaan header.php, halkan ayaan ku qeexaynaa
 * si looga fogaado khaladka "Undefined variable $user_role"
 */
$user_role = $_SESSION['role'] ?? 'Staff'; 

// --- QAYBTA PHP: Diyaarinta Order-ka Cusub ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['custName'])) {
    $custName = mysqli_real_escape_string($conn, $_POST['custName']);
    $menu_id = $_POST['menu_id'];

    $get_item = $conn->query("SELECT name, price FROM menu WHERE id='$menu_id'");
    
    if ($get_item && $get_item->num_rows > 0) {
        $item_data = $get_item->fetch_assoc();
        $total = $item_data['price'];
        $item_name = mysqli_real_escape_string($conn, $item_data['name']);

        $insert = $conn->query("INSERT INTO orders (customer_name, menu_id, item_name, total_price, status) 
                                VALUES ('$custName', '$menu_id', '$item_name', '$total', 'Pending')");
        
        if($insert) {
            echo "<script>window.location='orders_live.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 p-4 bg-white rounded-4 shadow-sm border-start border-5 border-success">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="fas fa-bolt text-success me-2"></i>Live Orders</h3>
            <p class="text-muted small mb-0">Dalabyada hadda socda. Markii la dhameeyo riix "Done".</p>
        </div>
        <div class="d-flex gap-2">
            <a href="logout.php" class="btn btn-outline-danger shadow-sm fw-bold px-4 py-2 rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
            <button class="btn btn-success shadow-sm fw-bold px-4 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#orderModal">
                <i class="fas fa-cart-plus me-2"></i>New Order
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">CUSTOMER</th>
                        <th class="py-3 text-muted small fw-bold">ITEM</th>
                        <th class="py-3 text-muted small fw-bold">TOTAL</th>
                        <th class="py-3 text-muted small fw-bold">STATUS</th>
                        <th class="text-end pe-4 py-3 text-muted small fw-bold">ACTION</th>
                    </tr>
                </thead>
                <tbody id="orderTable">
                    <?php
                    $query = "SELECT o.*, m.name as food_name 
                              FROM orders o 
                              LEFT JOIN menu m ON o.menu_id = m.id 
                              WHERE o.status='Pending' 
                              ORDER BY o.id DESC";
                    
                    $get_orders = $conn->query($query);

                    if ($get_orders && $get_orders->num_rows > 0):
                        while($order = $get_orders->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['food_name'] ?? $order['item_name'] ?? 'Cuntada waa la tirtiray'); ?></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Cooking...</span></td>
                        <td class="text-end pe-4">
                            <?php if ($user_role !== 'Customer'): ?>
                                <a href="complete_order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-check me-1"></i> Done
                                </a>
                            <?php else: ?>
                                <span class="text-muted small italic">Waiting...</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            <i class="fas fa-inbox fa-3x mb-3 d-block opacity-25"></i>
                            Ma jiraan dalabyo hadda socda.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="orderForm" class="modal-content border-0 shadow-lg rounded-4" method="POST">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">CUSTOMER NAME</label>
                    <input type="text" name="custName" class="form-control bg-light border-0 py-3 px-3 shadow-none rounded-3" value="<?= ($user_role === 'Customer') ? ($_SESSION['username'] ?? '') : '' ?>" placeholder="Magaca macmiilka" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">SELECT FOOD ITEM</label>
                    <select name="menu_id" class="form-select bg-light border-0 py-3 px-3 shadow-none rounded-3" required>
                        <option value="">-- Dooro Cuntada --</option>
                        <?php
                        $foods = $conn->query("SELECT * FROM menu WHERE status='Available' ORDER BY name ASC");
                        while($f = $foods->fetch_assoc()):
                        ?>
                        <option value="<?php echo $f['id']; ?>"><?php echo $f['name']; ?> - $<?php echo $f['price']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="submit" class="btn btn-success w-100 fw-bold py-3 rounded-pill shadow-sm">
                    Confirm Order
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
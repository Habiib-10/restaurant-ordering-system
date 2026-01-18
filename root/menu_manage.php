<?php 
include 'includes/db_config.php'; 
include 'includes/header.php'; 

/** * XANIBAADDA ROLE-KA CUSTOMER:
 * Haddii qofka soo galay uu yahay 'Customer', u diid inuu arko boggan.
 */
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Customer') {
    echo "
    <div class='container mt-5'>
        <div class='alert alert-danger shadow-sm rounded-4 p-5 border-0 text-center'>
            <div class='mb-4'>
                <i class='fas fa-lock fa-4x opacity-25'></i>
            </div>
            <h2 class='fw-bold text-dark'>Access Denied!</h2>
            <p class='text-muted fs-5'>Ka raali ahow, boggan waxaa geli kara oo kaliya Maamulka. Maadaama aad tahay <b>Customer</b>, uma oggolaan karno inaad beddesho Menu-ga.</p>
            <hr class='my-4'>
            <a href='index.php' class='btn btn-danger rounded-pill px-5 py-2 shadow-sm fw-bold'>Kuna laabo Dashboard-ka</a>
        </div>
    </div>";
    include 'includes/footer.php';
    exit(); // Jooji koodhka inta kale
}

// --- QAYBTA PHP: Diiwaangelinta & Wax ka bedelka (Wuxuu u furan yahay Admin/Staff kaliya) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (empty($id)) {
        $conn->query("INSERT INTO menu (name, price, status) VALUES ('$name', '$price', '$status')");
    } else {
        $conn->query("UPDATE menu SET name='$name', price='$price', status='$status' WHERE id='$id'");
    }
    echo "<script>window.location='menu_manage.php';</script>";
}
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 p-4 bg-white rounded-4 shadow-sm">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="fas fa-utensils text-warning me-2"></i>Manage Menu</h3>
            <p class="text-muted small mb-0">Halkan ku dar ama ku beddel raashinka maqaayadda.</p>
        </div>
        <button class="btn btn-warning shadow-sm fw-bold px-4 py-2 rounded-pill" onclick="openMenuModal()">
            <i class="fas fa-plus-circle me-2"></i>Add Food
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">FOOD ITEM</th>
                        <th class="py-3 text-muted small fw-bold">PRICE</th>
                        <th class="py-3 text-muted small fw-bold">STATUS</th>
                        <th class="text-end pe-4 py-3 text-muted small fw-bold">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="menuTable">
                    <?php
                    $get_menu = $conn->query("SELECT * FROM menu ORDER BY id DESC");
                    while($row = $get_menu->fetch_assoc()):
                        $status_class = ($row['status'] == 'Available') ? 'bg-success' : 'bg-danger';
                    ?>
                    <tr>
                        <td class="ps-4"><span class="fw-bold text-dark"><?php echo $row['name']; ?></span></td>
                        <td><span class="fw-bold text-primary">$<?php echo number_format($row['price'], 2); ?></span></td>
                        <td>
                            <span class="badge <?php echo $status_class; ?> bg-opacity-10 <?php echo str_replace('bg-', 'text-', $status_class); ?> rounded-pill px-3">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-light btn-sm rounded-circle border shadow-sm p-2 me-2" 
                                    onclick="editMenu('<?php echo $row['id']; ?>', '<?php echo addslashes($row['name']); ?>', '<?php echo $row['price']; ?>', '<?php echo $row['status']; ?>')">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <a href="delete_menu.php?id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm rounded-circle border shadow-sm p-2" onclick="return confirm('Ma hubtaa?')">
                                <i class="fas fa-trash text-danger"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="menuModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="menuForm" class="modal-content border-0 shadow-lg rounded-4" method="POST">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0" id="modalTitle">Food Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="id" id="menuId">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NAME</label>
                    <input type="text" name="name" id="foodName" class="form-control bg-light border-0 py-3 px-3 shadow-none" placeholder="Magaca cuntada" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold text-muted">PRICE ($)</label>
                        <input type="number" step="0.01" name="price" id="foodPrice" class="form-control bg-light border-0 py-3 px-3 shadow-none" placeholder="0.00" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-bold text-muted">STATUS</label>
                        <select name="status" id="foodStatus" class="form-select bg-light border-0 py-3 px-3 shadow-none">
                            <option value="Available">Available</option>
                            <option value="Sold Out">Sold Out</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="submit" class="btn btn-dark w-100 fw-bold py-3 rounded-pill shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editMenu(id, name, price, status) {
    document.getElementById('modalTitle').innerText = "Edit Food Item";
    document.getElementById('menuId').value = id;
    document.getElementById('foodName').value = name;
    document.getElementById('foodPrice').value = price;
    document.getElementById('foodStatus').value = status;
    new bootstrap.Modal(document.getElementById('menuModal')).show();
}
function openMenuModal() {
    document.getElementById('modalTitle').innerText = "Add New Food";
    document.getElementById('menuForm').reset();
    document.getElementById('menuId').value = "";
    new bootstrap.Modal(document.getElementById('menuModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
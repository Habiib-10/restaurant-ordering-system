<?php 
// session_start() halkan looma baahna waayo header.php ayuu ku jiraa
include 'includes/db_config.php'; 
include 'includes/header.php'; 
?>

<style>
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .status-badge { font-size: 0.75rem; font-weight: 600; padding: 6px 12px; }
    .card-stat { border-left: 4px solid #ffc107 !important; }
    
    /* Qurxinta Table-ka marka la daabacayo */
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
            <button class="btn btn-success shadow-sm rounded-pill px-4 fw-bold" id="exportBtn">
                <i class="fas fa-file-excel me-2"></i>Export Excel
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
                        <h3 class="fw-bold mb-0 text-dark" id="historyTotalRevenue">$0.00</h3>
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
                        <h3 class="fw-bold mb-0 text-dark" id="historyTotalOrders">0</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body p-4">
            <form class="row g-3 align-items-end" id="filterForm">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">From Date</label>
                    <input type="date" class="form-control border-0 bg-light rounded-3 py-2" id="dateFrom">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">To Date</label>
                    <input type="date" class="form-control border-0 bg-light rounded-3 py-2" id="dateTo">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Customer Name</label>
                    <input type="text" class="form-control border-0 bg-light rounded-3 py-2" placeholder="Search Macmiil..." id="searchCust">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-dark w-100 rounded-3 py-2 fw-bold" onclick="loadHistory()">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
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
                        <th class="py-3 text-muted">AMOUNT PAID</th>
                        <th class="text-center py-3 text-muted">STATUS</th>
                    </tr>
                </thead>
                <tbody id="salesHistoryTable">
                    <tr>
                        <td class="ps-4 text-muted fw-bold">#ORD-5541</td>
                        <td>Dec 23, 2025 | 10:45 AM</td>
                        <td><span class="fw-bold">Maxamed Cali</span></td>
                        <td><span class="text-dark fw-bold">$25.50</span></td>
                        <td class="text-center">
                            <span class="status-badge badge rounded-pill bg-soft-success">
                                <i class="fas fa-check-circle me-1"></i> Completed
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center no-print">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link rounded-circle me-2" href="#">Prev</a></li>
                    <li class="page-item active"><a class="page-link rounded-circle me-2" href="#">1</a></li>
                    <li class="page-item"><a class="page-link rounded-circle" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
document.addEventListener('DOMContentLoaded', () => {
    refreshAll();

    // 1. Menu Form Submission (Save/Update Menu Item)
    const menuForm = document.getElementById('menuForm');
    if (menuForm) {
        menuForm.onsubmit = async (e) => {
            e.preventDefault();
            const res = await fetch('api/save_menu.php', { 
                method: 'POST', 
                body: new FormData(menuForm) 
            });
            const result = await res.json();
            if (result.status === 'success') {
                bootstrap.Modal.getInstance(document.getElementById('menuModal')).hide();
                refreshAll();
            }
        };
    }

    // 2. Order Form Submission (New Order Save)
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.onsubmit = async (e) => {
            e.preventDefault();
            const data = {
                customer_name: document.getElementById('custName').value,
                menu_id: document.getElementById('foodSelect').value
            };

            const res = await fetch('api/save_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await res.json();
            if (result.status === 'success') {
                bootstrap.Modal.getInstance(document.getElementById('orderModal')).hide();
                orderForm.reset();
                refreshAll();
            }
        };
    }

    // 3. Populate Food Selection in Order Modal
    const orderModal = document.getElementById('orderModal');
    if (orderModal) {
        orderModal.addEventListener('show.bs.modal', async () => {
            const res = await fetch('api/get_menu.php');
            const items = await res.json();
            const select = document.getElementById('foodSelect');
            
            select.innerHTML = '<option value="">-- Dooro Raashinka --</option>' + 
                items.filter(i => i.status === 'Available').map(i => 
                    `<option value="${i.id}">${i.name} - $${i.price}</option>`
                ).join('');
        });
    }
});

// Refresh dhammaan xogta bogga
async function refreshAll() {
    if (document.getElementById('menuTable')) loadMenu();
    if (document.getElementById('orderTable')) loadOrders();
    if (document.getElementById('statSales')) loadDashboardStats();
}

// Load Dashboard Stats
async function loadDashboardStats() {
    try {
        const res = await fetch('api/get_stats.php');
        const stats = await res.json();
        document.getElementById('statSales').innerText = `$${parseFloat(stats.total_revenue).toFixed(2)}`;
        document.getElementById('statOrders').innerText = stats.total_orders;
        document.getElementById('statMenu').innerText = stats.active_menu;
    } catch (e) { console.log("Stats Error:", e); }
}

// Load Menu Table
async function loadMenu() {
    const res = await fetch('api/get_menu.php');
    const menu = await res.json();
    const table = document.getElementById('menuTable');
    if(!table) return;

    table.innerHTML = menu.map(m => `
        <tr>
            <td class="ps-4 fw-bold text-dark">${m.name}</td>
            <td class="fw-bold text-success">$${m.price}</td>
            <td>
                <span class="badge ${m.status === 'Available' ? 'bg-success' : 'bg-danger'} bg-opacity-10 ${m.status === 'Available' ? 'text-success' : 'text-danger'} rounded-pill px-3">
                    ${m.status}
                </span>
            </td>
            <td class="text-end pe-4">
                <button class="btn btn-sm btn-light border rounded-pill me-1" onclick="editMenu(${m.id}, '${m.name}', ${m.price}, '${m.status}')">
                    <i class="fas fa-edit text-primary"></i>
                </button>
                <button class="btn btn-sm btn-light border rounded-pill" onclick="deleteMenu(${m.id})">
                    <i class="fas fa-trash text-danger"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// Load Live Orders
async function loadOrders() {
    const res = await fetch('api/get_orders.php?type=Pending');
    const orders = await res.json();
    const table = document.getElementById('orderTable');
    if(!table) return;

    table.innerHTML = orders.map(o => `
        <tr>
            <td class="ps-4 fw-bold text-dark">${o.customer_name}</td>
            <td class="text-muted small">${o.item_name}</td>
            <td class="fw-bold text-dark">$${o.total_price}</td>
            <td><span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Pending</span></td>
            <td class="text-end pe-4">
                <button class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm" onclick="completeOrder(${o.id})">
                    <i class="fas fa-check me-1"></i> Done
                </button>
                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm" onclick="deleteOrder(${o.id})">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// Action Functions
function editMenu(id, name, price, status) {
    document.getElementById('menuId').value = id;
    document.getElementById('foodName').value = name;
    document.getElementById('foodPrice').value = price;
    document.getElementById('foodStatus').value = status;
    document.getElementById('modalTitle').innerText = 'Edit Food Item';
    new bootstrap.Modal(document.getElementById('menuModal')).show();
}

async function deleteMenu(id) {
    if (confirm('Ma hubtaa inaad tirtirto raashinkan?')) {
        const res = await fetch(`api/delete_menu.php?id=${id}`);
        const result = await res.json();
        if (result.status === 'success') refreshAll();
    }
}

async function completeOrder(id) {
    const res = await fetch(`api/complete_order.php?id=${id}`);
    const result = await res.json();
    if (result.status === 'success') refreshAll();
}

async function deleteOrder(id) {
    if (confirm('Ma hubtaa inaad kansasho dalabkan?')) {
        const res = await fetch(`api/delete_order.php?id=${id}`);
        const result = await res.json();
        if (result.status === 'success') refreshAll();
    }
}
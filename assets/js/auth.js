document.addEventListener('DOMContentLoaded', () => {
  // --- 1. SIDEBAR & UI ---
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggleMenu');
  if (toggleBtn) toggleBtn.onclick = () => sidebar.classList.toggle('active');

  // --- 2. MENU LOGIC (ADD, EDIT, DELETE) ---
  const menuTableBody = document.getElementById('menuTableBody');
  const addForm = document.getElementById('addMenuForm');
  const editForm = document.getElementById('editMenuForm');
  let rowToEdit = null;

  // Shaqa Delete-ka
  window.deleteItem = (btn) => {
    if (confirm('Ma hubtaa inaad tirtirto?')) btn.closest('tr').remove();
  };

  // Furista Modal-ka Edit-ka
  window.prepareEdit = (btn) => {
    rowToEdit = btn.closest('tr');
    document.getElementById('editFoodName').value = rowToEdit.querySelector('.food-name').innerText;
    document.getElementById('editFoodPrice').value = rowToEdit.querySelector('.food-price').innerText.replace('$', '');
    document.getElementById('editFoodCategory').value = rowToEdit.querySelector('.badge').innerText;
    new bootstrap.Modal(document.getElementById('editItemModal')).show();
  };

  // Keydinta Isbeddelka (Update)
  if (editForm) {
    editForm.onsubmit = (e) => {
      e.preventDefault();
      const name = document.getElementById('editFoodName').value;
      const price = document.getElementById('editFoodPrice').value;
      const cat = document.getElementById('editFoodCategory').value;

      rowToEdit.querySelector('.food-name').innerText = name;
      rowToEdit.querySelector('.food-price').innerText = `$${parseFloat(price).toFixed(2)}`;
      const badge = rowToEdit.querySelector('.badge');
      badge.innerText = cat;
      badge.className = `badge px-3 py-2 ${getBadgeClass(cat)}`;

      bootstrap.Modal.getInstance(document.getElementById('editItemModal')).hide();
    };
  }

  // Ku darista Cunto Cusub (Add)
  if (addForm) {
    addForm.onsubmit = (e) => {
      e.preventDefault();
      const name = document.getElementById('foodName').value;
      const price = document.getElementById('foodPrice').value;
      const cat = document.getElementById('foodCategory').value;

      const html = `
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://via.placeholder.com/50" class="food-img shadow-sm">
                            <span class="fw-bold food-name">${name}</span>
                        </div>
                    </td>
                    <td><span class="badge ${getBadgeClass(cat)} px-3 py-2">${cat}</span></td>
                    <td><span class="fw-bold text-dark food-price">$${parseFloat(price).toFixed(2)}</span></td>
                    <td><span class="text-success small fw-bold"><i class="fas fa-circle me-1 small"></i> Available</span></td>
                    <td class="text-end pe-4">
                        <button class="btn btn-action btn-outline-primary me-1" onclick="prepareEdit(this)"><i class="fas fa-pen small"></i></button>
                        <button class="btn btn-action btn-outline-danger" onclick="deleteItem(this)"><i class="fas fa-trash-alt small"></i></button>
                    </td>
                </tr>`;
      menuTableBody.insertAdjacentHTML('afterbegin', html);
      bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
      addForm.reset();
    };
  }

  function getBadgeClass(cat) {
    if (cat === 'Drinks') return 'badge-drinks';
    if (cat === 'Desserts') return 'badge-desserts';
    return 'badge-fastfood';
  }

  // --- 3. LOGIN & REGISTER API (XOGTAADII HORE) ---
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
      };
      try {
        const res = await fetch('../../api/routes/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        const result = await res.json();
        if (res.ok) {
          localStorage.setItem('user_token', result.token);
          localStorage.setItem('user_role', result.role);
          alert("Guul! Soo dhowow.");
          window.location.href = result.role === 'Admin' ? '../admin/dashboard.html' : '../customer/index.html';
        } else {
          alert(result.message || "Email ama Password khalad ah.");
        }
      } catch (err) { alert("Xiriirka API-ga waa uu go'an yahay."); }
    });
  }
});
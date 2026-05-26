/**
 * app.js — Employee CRUD via Ajax + jQuery
 * Calls api.php which uses MySQL Stored Procedures
 */

const API = 'api.php';

let allEmployees = [];           // cache for search filtering
let empModal, delModal;

$(document).ready(function () {
  // Bootstrap modal instances
  empModal = new bootstrap.Modal($('#empModal')[0]);
  delModal = new bootstrap.Modal($('#delModal')[0]);

  loadEmployees();              // initial load

  // ── Open Add Modal ──────────────────────────
  $('#btnAdd').on('click', function () {
    openAddModal();
  });

  // ── Save (Create / Update) ──────────────────
  $('#btnSave').on('click', function () {
    saveEmployee();
  });

  // ── Confirm Delete ──────────────────────────
  $('#btnConfirmDel').on('click', function () {
    confirmDelete();
  });

  // ── Live Search ─────────────────────────────
  $('#searchInput').on('keyup', function () {
    const q = $(this).val().toLowerCase();
    filterTable(q);
  });

  // ── Enter key submits modal form ────────────
  $('#empModal').on('keydown', function (e) {
    if (e.key === 'Enter') saveEmployee();
  });
});


/* ═══════════════════════════════════════════════
   LOAD ALL EMPLOYEES
═══════════════════════════════════════════════ */
function loadEmployees() {
  showLoadingRow();

  $.ajax({
    url: API + '?action=getAll',
    method: 'GET',
    dataType: 'json',
    success: function (res) {
      if (res.success) {
        allEmployees = res.data;
        renderTable(allEmployees);
        updateStats(allEmployees);
      } else {
        showError('Could not load employees: ' + res.message);
        showEmptyRow('Failed to load data.');
      }
    },
    error: function () {
      showError('Server error while loading employees.');
      showEmptyRow('Server error.');
    }
  });
}


/* ═══════════════════════════════════════════════
   RENDER TABLE
═══════════════════════════════════════════════ */
function renderTable(data) {
  const tbody = $('#tableBody');
  tbody.empty();

  if (!data || data.length === 0) {
    showEmptyRow('No employees found. Click "Add Employee" to get started.');
    return;
  }

  $.each(data, function (i, emp) {
    const deptClass = 'dept-' + (emp.department || 'default').replace(/\s+/g, '');
    const date = emp.created_at ? emp.created_at.split(' ')[0] : '—';
    const salary = parseFloat(emp.salary || 0).toLocaleString('en-US', { minimumFractionDigits: 2 });

    const row = `
      <tr>
        <td><span style="color:var(--muted);font-size:.8rem;">${i + 1}</span></td>
        <td>
          <div style="font-weight:600;">${escHtml(emp.name)}</div>
        </td>
        <td style="color:var(--muted);">${escHtml(emp.email)}</td>
        <td style="color:var(--muted);">${escHtml(emp.phone || '—')}</td>
        <td>
          <span class="dept-badge ${deptClass}">${escHtml(emp.department || '—')}</span>
        </td>
        <td class="salary-val">$${salary}</td>
        <td style="color:var(--muted);font-size:.8rem;">${date}</td>
        <td class="text-center">
          <button class="btn-edit me-1" onclick="openEditModal(${emp.id})" title="Edit">
            <i class="bi bi-pencil"></i>
          </button>
          <button class="btn-del" onclick="openDeleteModal(${emp.id}, '${escHtml(emp.name)}')" title="Delete">
            <i class="bi bi-trash3"></i>
          </button>
        </td>
      </tr>`;
    tbody.append(row);
  });
}


/* ═══════════════════════════════════════════════
   UPDATE STAT CARDS
═══════════════════════════════════════════════ */
function updateStats(data) {
  if (!data || data.length === 0) { // Reset stats if no data
    $('#statTotal, #statDepts, #statAvgSalary, #statMaxSalary').text('0');
    return;
  } 

  const total   = data.length;
  const depts   = new Set(data.map(e => e.department).filter(Boolean)).size; // Count unique departments
  const salaries = data.map(e => parseFloat(e.salary) || 0); // Extract salaries as numbers
  const avg     = salaries.reduce((a, b) => a + b, 0) / total; // Calculate average salary
  const max     = Math.max(...salaries); // Calculate max salary

  $('#statTotal').text(total);
  $('#statDepts').text(depts);
  $('#statAvgSalary').text(avg.toLocaleString('en-US', { maximumFractionDigits: 0 }));
  $('#statMaxSalary').text(max.toLocaleString('en-US', { maximumFractionDigits: 0 }));
}


/* ═══════════════════════════════════════════════
   OPEN ADD MODAL
═══════════════════════════════════════════════ */
function openAddModal() {
  clearForm();
  $('#modalTitle').html('<i class="bi bi-person-plus me-2"></i>Add Employee');
  $('#saveTxt').text('Save Employee');
  empModal.show();
}


/* ═══════════════════════════════════════════════
   OPEN EDIT MODAL — fetch single employee
═══════════════════════════════════════════════ */
function openEditModal(id) {
  clearForm();
  $('#modalTitle').html('<i class="bi bi-pencil me-2"></i>Edit Employee');
  $('#saveTxt').text('Update Employee');

  // Show spinner while loading
  setBtnLoading('#btnSave', '#saveSpinner', true);
  empModal.show();

  $.ajax({
    url: API + '?action=getOne&id=' + id,
    method: 'GET',
    dataType: 'json',
    success: function (res) {
      if (res.success) {
        const e = res.data;
        $('#empId').val(e.id);
        $('#empName').val(e.name);
        $('#empEmail').val(e.email);
        $('#empPhone').val(e.phone);
        $('#empDept').val(e.department);
        $('#empSalary').val(e.salary);
      } else {
        showFormError(res.message || 'Could not load employee data.');
      }
    },
    error: function () {
      showFormError('Server error. Please try again.');
    },
    complete: function () {
      setBtnLoading('#btnSave', '#saveSpinner', false);
    }
  });
}


/* ═══════════════════════════════════════════════
   SAVE EMPLOYEE (Create or Update)
═══════════════════════════════════════════════ */
function saveEmployee() {
  hideFormError();

  const id   = $('#empId').val();
  const data = {
    id:         id,
    name:       $.trim($('#empName').val()),
    email:      $.trim($('#empEmail').val()),
    phone:      $.trim($('#empPhone').val()),
    department: $('#empDept').val(),
    salary:     $('#empSalary').val()
  };

  // Client-side validation
  if (!data.name)       { showFormError('Full name is required.');       return; }
  if (!data.email)      { showFormError('Email address is required.');   return; }
  if (!data.phone)      { showFormError('Phone number is required.');    return; }
  if (!data.department) { showFormError('Please select a department.');  return; }
  if (!data.salary || isNaN(data.salary)) { showFormError('Enter a valid salary.'); return; }

  const isEdit = id !== '';
  const action = isEdit ? 'update' : 'create';

  // Prevent duplicate email/phone for other employees
  const normalizedEmail = data.email.toLowerCase();
  const emailExists = allEmployees.some(function (e) {
    return e.email && e.email.toLowerCase() === normalizedEmail && String(e.id) !== String(id);
  });
  const phoneExists = allEmployees.some(function (e) {
    return e.phone && e.phone === data.phone && String(e.id) !== String(id);
  });

  if (emailExists) { showFormError('This email address is already used.'); return; }
  if (phoneExists) { showFormError('This phone number is already used.'); return; }

  setBtnLoading('#btnSave', '#saveSpinner', true);

  $.ajax({
    url: API + '?action=' + action,
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify(data),
    dataType: 'json',
    success: function (res) {
      if (res.success) {
        empModal.hide();
        showSuccess(res.message);
        loadEmployees();
      } else {
        showFormError(res.message || 'Operation failed.');
      }
    },
    error: function () {
      showFormError('Server error. Please try again.');
    },
    complete: function () {
      setBtnLoading('#btnSave', '#saveSpinner', false);
    }
  });
}


/* ═══════════════════════════════════════════════
   OPEN DELETE MODAL
═══════════════════════════════════════════════ */
function openDeleteModal(id, name) {
  $('#delId').val(id);
  $('#delName').text('Delete "' + name + '"? This cannot be undone.');
  delModal.show();
}


/* ═══════════════════════════════════════════════
   CONFIRM DELETE
═══════════════════════════════════════════════ */
function confirmDelete() {
  const id = $('#delId').val();
  if (!id) return;

  setBtnLoading('#btnConfirmDel', '#delSpinner', true);

  $.ajax({
    url: API + '?action=delete',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ id: id }),
    dataType: 'json',
    success: function (res) {
      if (res.success) {
        delModal.hide();
        showSuccess(res.message);
        loadEmployees();
      } else {
        showError(res.message || 'Delete failed.');
      }
    },
    error: function () {
      showError('Server error. Please try again.');
    },
    complete: function () {
      setBtnLoading('#btnConfirmDel', '#delSpinner', false);
    }
  });
}


/* ═══════════════════════════════════════════════
   SEARCH / FILTER
═══════════════════════════════════════════════ */
function filterTable(q) {
  if (!q) {
    renderTable(allEmployees);
    return;
  }
  const filtered = allEmployees.filter(function (e) {
    return (e.name        || '').toLowerCase().includes(q) ||
           (e.email       || '').toLowerCase().includes(q) ||
           (e.phone       || '').toLowerCase().includes(q) ||
           (e.department  || '').toLowerCase().includes(q);
  });
  renderTable(filtered);
}


/* ═══════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════ */

// Escape HTML to prevent XSS
function escHtml(str) {
  return $('<div>').text(str || '').html();
}

// Show loading row
function showLoadingRow() {
  $('#tableBody').html(`
    <tr id="loadingRow">
      <td colspan="8" class="text-center">
        <div class="spinner-border spinner-border-sm text-primary me-2"></div>
        Loading data…
      </td>
    </tr>`);
}

// Show empty state
function showEmptyRow(msg) {
  $('#tableBody').html(`
    <tr id="emptyRow">
      <td colspan="8" class="text-center">
        <i class="bi bi-inbox" style="font-size:2rem;color:var(--muted);"></i>
        <div class="mt-2">${msg}</div>
      </td>
    </tr>`);
}

// Modal form error
function showFormError(msg) {
  $('#formError').text(msg).removeClass('d-none');
}
function hideFormError() {
  $('#formError').addClass('d-none').text('');
}

// Clear modal form
function clearForm() {
  $('#empId, #empName, #empEmail, #empPhone, #empSalary').val('');
  $('#empDept').val('');
  hideFormError();
}

// Button loading state
function setBtnLoading(btn, spinner, loading) {
  if (loading) {
    $(btn).attr('disabled', true);
    $(spinner).removeClass('d-none');
  } else {
    $(btn).attr('disabled', false);
    $(spinner).addClass('d-none');
  }
}

// Toast notifications
function showSuccess(msg) {
  showToast(msg, 'success', 'bi-check-circle-fill');
}
function showError(msg) {
  showToast(msg, 'error', 'bi-x-circle-fill');
}
function showToast(msg, type, icon) {
  const id = 'toast_' + Date.now();
  const html = `
    <div id="${id}" class="toast-item ${type}">
      <i class="bi ${icon}"></i>
      <span>${escHtml(msg)}</span>
    </div>`;
  $('#toastBox').append(html);
  setTimeout(function () { $('#' + id).fadeOut(300, function () { $(this).remove(); }); }, 3500);
}

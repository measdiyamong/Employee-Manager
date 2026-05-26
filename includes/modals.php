<!-- ================================================
     includes/modals.php — Add/Edit & Delete Modals
     ================================================ -->

<!-- ── Add / Edit Employee Modal ──────────────── -->
<div class="modal fade" id="empModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:12px; border:none;">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">
          <i class="bi bi-person-plus me-2"></i>Add Employee
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <!-- Hidden ID field for edit mode -->
        <input type="hidden" id="empId" />

        <div class="row g-3">
          <!-- Full Name -->
          <div class="col-12">
            <label class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" id="empName" class="form-control" placeholder="e.g. John Smith" />
          </div>

          <!-- Email -->
          <div class="col-12">
            <label class="form-label">Email Address <span class="text-danger">*</span></label>
            <input type="email" id="empEmail" class="form-control" placeholder="john@example.com" />
          </div>

          <!-- Phone -->
          <div class="col-md-6">
            <label class="form-label">Phone Number</label>
            <input type="text" id="empPhone" class="form-control" placeholder="012-345-6789" />
          </div>

          <!-- Department -->
          <div class="col-md-6">
            <label class="form-label">Department <span class="text-danger">*</span></label>
            <select id="empDept" class="form-select">
              <option value="">Select…</option>
              <option>Engineering</option>
              <option>Marketing</option>
              <option>Finance</option>
              <option>HR</option>
              <option>Operations</option>
            </select>
          </div>

          <!-- Salary -->
          <div class="col-12">
            <label class="form-label">Salary (USD) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text" style="border-color:var(--border);">$</span>
              <input type="number" id="empSalary" class="form-control" placeholder="5000" min="0" step="100" />
            </div>
          </div>
        </div>

        <!-- Validation Error Alert -->
        <div id="formError" class="alert alert-danger mt-3 d-none py-2 px-3"
          style="font-size:.85rem; border-radius:8px;">
        </div>
      </div>

      <div class="modal-footer border-0 pt-0 px-4 pb-4">
        <button class="btn btn-light me-auto" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-save" id="btnSave">
          <span id="saveSpinner" class="spinner-border spinner-sm me-1 d-none"></span>
          <span id="saveTxt">Save Employee</span>
        </button>
      </div>

    </div>
  </div>
</div>


<!-- ── Delete Confirmation Modal ──────────────── -->
<div class="modal fade" id="delModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius:12px; border:none;">

      <div class="modal-body text-center p-4">
        <div style="font-size:2.5rem; color:var(--danger);">
          <i class="bi bi-trash3"></i>
        </div>
        <h6 class="mt-2 fw-bold">Delete Employee?</h6>
        <p class="text-muted" style="font-size:.85rem;" id="delName">
          This action cannot be undone.
        </p>
        <input type="hidden" id="delId" />
        <div class="d-flex gap-2 justify-content-center mt-3">
          <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-danger" id="btnConfirmDel" style="border-radius:8px;">
            <span id="delSpinner" class="spinner-border spinner-sm me-1 d-none"></span>
            Delete
          </button>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- ── Toast Notification Container ───────────── -->
<div id="toastBox"></div>

<!-- Bootstrap 5 Bundle (JS + Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- App Logic -->
<script src="assets/js/app.js"></script>

</body>

</html>
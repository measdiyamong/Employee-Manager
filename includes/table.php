<!-- ================================================
     includes/table.php — Employee Data Table
     ================================================ -->
<div class="main-card">

  <!-- Card Header: title + search + add button -->
  <div class="card-header">
    <div class="card-title">
      <i class="bi bi-table me-2" style="color:var(--primary);"></i>Employee Records
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput"
               placeholder="Search employees…"
               style="width:200px;" />
      </div>
      <button class="btn-add" id="btnAdd">
        <i class="bi bi-plus-lg"></i> Add Employee
      </button>
    </div>
  </div>

  <!-- Responsive Table -->
  <div class="table-responsive">
    <table class="table mb-0" id="empTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
          <th>Salary</th>
          <th>Added</th>
          <th class="text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="tableBody">
        <tr id="loadingRow">
          <td colspan="8" class="text-center">
            <div class="spinner-border spinner-border-sm text-primary me-2"></div>
            Loading data…
          </td>
        </tr>
      </tbody>
    </table>
  </div>

</div><!-- /main-card -->

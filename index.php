<?php
// ================================================
// index.php — Main Entry Point
// Assembles all page partials via PHP include
// ================================================
?>
<?php include 'includes/header.php'; ?>

<!-- ── Main Content ──────────────────────────── -->
<div class="container-fluid px-4 py-4" style="max-width:1200px;">

  <!-- Stat Cards -->
  <?php include 'includes/stats.php'; ?>

  <!-- Employee Table -->
  <?php include 'includes/table.php'; ?>

</div><!-- /container -->

<!-- Modals + Toast -->
<?php include 'includes/modals.php'; ?>


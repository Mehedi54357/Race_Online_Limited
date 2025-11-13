<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🏢 Race Online Limited ERP Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
.navbar-dark { background: linear-gradient(to right, #003366, #0066cc); }
.dropdown-menu { background: #fff; border-radius: 8px; }
.dropdown-menu a { color: #000; }
.dropdown-menu a:hover { background: #007bff; color: #fff; }
#mainContent { padding: 30px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🏢 Race Online Limited</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- Fixed Asset -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">📦 Fixed Asset</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-page="asset_account.php">Asset Account</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_category.php">Asset Category</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_master.php">Asset Master</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_item.php">Asset Item</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_product.php">Asset Product</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_batch.php">Asset Batch</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_stock_list.php">Asset Stock List</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_voucher_list.php">Asset Voucher List</a></li>
            <li><a class="dropdown-item" href="#" data-page="asset_assignment.php">Asset Assignment</a></li>
          </ul>
        </li>

        <!-- Cashbook -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">💰 Cashbook</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Cash Transactions</a></li>
            <li><a class="dropdown-item" href="#">Expense Entry</a></li>
            <li><a class="dropdown-item" href="#">Payment History</a></li>
          </ul>
        </li>

        <!-- Reports -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">📊 Reports</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-page="reports.php">Monthly Report</a></li>
            <li><a class="dropdown-item" href="#" data-page="reports.php">Depreciation Report</a></li>
            <li><a class="dropdown-item" href="#" data-page="reports.php">Location Wise Report</a></li>
          </ul>
        </li>

      </ul>

      <span class="navbar-text text-white me-3"><i class="bi bi-person-circle"></i> Admin</span>
      <a href="#" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid" id="mainContent">
  <div class="text-center mt-5">
    <h3>Welcome to Race Online Limited ERP Dashboard</h3>
    <p>Select any module from the top menu to begin.</p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Load pages dynamically without reload
$('.dropdown-item[data-page]').click(function(e){
  e.preventDefault();
  let page = $(this).data('page');
  $('#mainContent').html('<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"></div><p>Loading...</p></div>');
  $('#mainContent').load('pages/' + page);
});
</script>

</body>
</html>

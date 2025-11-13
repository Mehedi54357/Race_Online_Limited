<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Product | Race Online Limited</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #00c6ff, #0072ff);
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .container {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      margin-top: 60px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .btn-primary {
      background-color: #0072ff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056cc;
    }
    .form-label {
      font-weight: 600;
    }
    .header {
      text-align: center;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h2>🏢 Race Online Limited</h2>
    <h4>Add New Product</h4>
  </div>

  <form method="POST" action="">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Product SKU</label>
        <input type="text" name="sku" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
          <option value="">Select Type</option>
          <option value="asset">Asset</option>
          <option value="non-asset">Non-Asset</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Purchase Price (৳)</label>
        <input type="number" name="purchase_price" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Purchase Date</label>
        <input type="date" name="purchase_date" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Product Life (months)</label>
        <input type="number" name="life_months" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Salvage Value (৳)</label>
        <input type="number" name="salvage_value" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Current Location</label>
        <input type="text" name="current_location" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" required>
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="submit" name="save" class="btn btn-primary px-5">💾 Save Product</button>
    </div>
  </form>

  <?php
  if (isset($_POST['save'])) {
      $sku = $_POST['sku'];
      $name = $_POST['name'];
      $type = $_POST['type'];
      $price = $_POST['purchase_price'];
      $date = $_POST['purchase_date'];
      $life = $_POST['life_months'];
      $salvage = $_POST['salvage_value'];
      $location = $_POST['current_location'];
      $qty = $_POST['quantity'];

      $sql = "INSERT INTO products (sku, name, type, purchase_price, purchase_date, life_months, salvage_value, current_location, quantity)
              VALUES ('$sku', '$name', '$type', '$price', '$date', '$life', '$salvage', '$location', '$qty')";
      
      if ($conn->query($sql) === TRUE) {
          echo "<div class='alert alert-success mt-4 text-center'>✅ Product Added Successfully!</div>";
      } else {
          echo "<div class='alert alert-danger mt-4 text-center'>❌ Error: " . $conn->error . "</div>";
      }
  }
  ?>
</div>

</body>
</html>

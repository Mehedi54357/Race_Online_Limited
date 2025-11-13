<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Products | Race Online Limited</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f0f8ff; font-family: 'Segoe UI', sans-serif; }
.container { margin-top: 50px; }
.table thead { background-color: #0072ff; color: #fff; }
</style>
</head>
<body>
<div class="container">
<h2 class="text-center text-primary mb-4">📦 All Products</h2>

<table class="table table-striped table-bordered">
<thead>
<tr>
<th>ID</th>
<th>SKU</th>
<th>Name</th>
<th>Type</th>
<th>Price (৳)</th>
<th>Purchase Date</th>
<th>Life (months)</th>
<th>Salvage</th>
<th>Location</th>
<th>Quantity</th>
<th>Created At</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['sku']}</td>
        <td>{$row['name']}</td>
        <td>{$row['type']}</td>
        <td>{$row['purchase_price']}</td>
        <td>{$row['purchase_date']}</td>
        <td>{$row['life_months']}</td>
        <td>{$row['salvage_value']}</td>
        <td>{$row['current_location']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['created_at']}</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='11' class='text-center'>No Products Found</td></tr>";
}
?>
</tbody>
</table>
</div>
</body>
</html>

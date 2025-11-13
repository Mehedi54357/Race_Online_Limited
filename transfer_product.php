<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transfer Product | Race Online Limited</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f0fff0; font-family: 'Segoe UI', sans-serif; }
.container { margin-top: 50px; }
</style>
</head>
<body>
<div class="container">
<h2 class="text-center text-success mb-4">🚚 Transfer Product</h2>

<?php
if(isset($_POST['transfer'])){
    $product_id = $_POST['product_id'];
    $to_location = $_POST['to_location'];
    $from_location = $_POST['from_location'];
    $note = $_POST['note'];
    $qty = $_POST['quantity'];

    // Update product current_location
    $conn->query("UPDATE products SET current_location='$to_location' WHERE id='$product_id'");

    // Insert into asset_location_logs
    $conn->query("INSERT INTO asset_location_logs (product_id, from_location, to_location, note) 
                  VALUES ('$product_id', '$from_location', '$to_location', '$note')");

    // Insert into transactions table
    $conn->query("INSERT INTO transactions (product_id, transaction_type, qty, from_location, to_location, note) 
                  VALUES ('$product_id','deliver','$qty','$from_location','$to_location','$note')");

    echo "<div class='alert alert-success text-center'>✅ Product Transferred Successfully!</div>";
}
?>

<form method="POST" class="mb-5">
<div class="row g-3">
<div class="col-md-4">
<label class="form-label">Select Product</label>
<select name="product_id" class="form-select" required>
<option value="">-- Select --</option>
<?php
$res = $conn->query("SELECT id, name, current_location FROM products");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['name']} ({$row['current_location']})</option>";
}
?>
</select>
</div>

<div class="col-md-4">
<label class="form-label">From Location</label>
<input type="text" name="from_location" class="form-control" required>
</div>

<div class="col-md-4">
<label class="form-label">To Location</label>
<select name="to_location" class="form-select" required>
<option value="Dhaka">Dhaka</option>
<option value="Sylhet">Sylhet</option>
<option value="Khulna">Khulna</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Quantity</label>
<input type="number" name="quantity" class="form-control" required>
</div>

<div class="col-md-6">
<label class="form-label">Note</label>
<input type="text" name="note" class="form-control">
</div>

<div class="text-center mt-3">
<button type="submit" name="transfer" class="btn btn-success px-5">Transfer</button>
</div>
</div>
</form>

<h4 class="text-center mb-3">Transfer Logs</h4>
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>Product</th>
<th>From</th>
<th>To</th>
<th>Quantity</th>
<th>Date</th>
<th>Note</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT t.*, p.name FROM transactions t JOIN products p ON t.product_id=p.id ORDER BY t.transfer_date DESC";
$result = $conn->query($sql);
if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['from_location']}</td>
        <td>{$row['to_location']}</td>
        <td>{$row['qty']}</td>
        <td>{$row['transfer_date']}</td>
        <td>{$row['note']}</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='6' class='text-center'>No Transfer Records</td></tr>";
}
?>
</tbody>
</table>

</div>
</body>
</html>

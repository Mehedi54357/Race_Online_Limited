<?php
include 'db.php';

// Helpers for depreciation
function months_between($startDate, $endDate){
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $diff = $start->diff($end);
    return ($diff->y*12) + $diff->m + ($diff->d>0?1:0);
}

function asset_values($purchase_price, $purchase_date, $life_months, $salvage=0){
    $today = date('Y-m-d');
    $months_passed = months_between($purchase_date, $today);
    if($months_passed > $life_months) $months_passed = $life_months;

    $monthly_depr = ($purchase_price - $salvage)/max($life_months,1);
    $market_value = max($purchase_price - ($monthly_depr*$months_passed), $salvage);
    $remaining_months = max($life_months - $months_passed,0);

    $end = new DateTime($purchase_date);
    $end->modify("+$life_months months");
    $estimated_end_date = $end->format('Y-m-d');

    return [
        'months_passed'=>$months_passed,
        'remaining_months'=>$remaining_months,
        'market_value'=>round($market_value,2),
        'estimated_end_date'=>$estimated_end_date
    ];
}

$id = $_GET['id'] ?? 0;
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
$asset = asset_values($product['purchase_price'], $product['purchase_date'], $product['life_months']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Asset View | <?= $product['name'] ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="mb-4">💰 Asset Details: <?= $product['name'] ?></h2>

  <table class="table table-bordered">
    <tr><th>SKU</th><td><?= $product['sku'] ?></td></tr>
    <tr><th>Type</th><td><?= $product['type'] ?></td></tr>
    <tr><th>Purchase Price</th><td><?= $product['purchase_price'] ?></td></tr>
    <tr><th>Purchase Date</th><td><?= $product['purchase_date'] ?></td></tr>
    <tr><th>Life (Months)</th><td><?= $product['life_months'] ?></td></tr>
    <tr><th>Months Passed</th><td><?= $asset['months_passed'] ?></td></tr>
    <tr><th>Remaining Months</th><td><?= $asset['remaining_months'] ?></td></tr>
    <tr><th>Market Value</th><td><?= $asset['market_value'] ?></td></tr>
    <tr><th>Estimated End Date</th><td><?= $asset['estimated_end_date'] ?></td></tr>
    <tr><th>Current Location</th><td><?= $product['current_location'] ?></td></tr>
    <tr><th>Quantity</th><td><?= $product['quantity'] ?></td></tr>
  </table>
</div>
</body>
</html>

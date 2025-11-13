<?php
function months_between($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $diff = $start->diff($end);
    return ($diff->y * 12) + $diff->m + ($diff->d > 0 ? 1 : 0);
}

function asset_values($purchase_price, $purchase_date, $life_months, $salvage=0, $as_of_date=null) {
    if(!$as_of_date) $as_of_date = date('Y-m-d');
    $months_passed = months_between($purchase_date, $as_of_date);
    if($months_passed > $life_months) $months_passed = $life_months;

    $monthly_depr = ($purchase_price - $salvage) / max($life_months, 1);
    $accumulated_depr = $monthly_depr * $months_passed;
    $market_value = max($purchase_price - $accumulated_depr, $salvage);
    $remaining_months = max($life_months - $months_passed, 0);

    $end = new DateTime($purchase_date);
    $end->modify("+{$life_months} months");
    $estimated_end_date = $end->format('Y-m-d');

    return [
        'months_passed' => $months_passed,
        'remaining_months' => $remaining_months,
        'market_value' => round($market_value, 2),
        'estimated_end_date' => $estimated_end_date
    ];
}
?>

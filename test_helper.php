<?php
require 'helpers.php';

$res = asset_values(100000, '2025-01-01', 60, 0, '2026-01-01');
print_r($res);
?>

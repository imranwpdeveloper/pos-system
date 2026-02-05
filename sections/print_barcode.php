<?php
require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $imwp_conn->prepare("SELECT name, barcode, sale_price FROM imwp_products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if(!$product){
    die("Invalid Product");
}

$name = $product['name'];
$barcode = $product['barcode'];
$price = number_format($product['sale_price'],2);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Print Barcode</title>

<style>

/* EXACT LABEL SIZE */
@page {
    size: 50mm 25mm;
    margin: 0;
}

html, body{
    width:50mm;
    height:25mm;
    margin:0;
    padding:0;
    overflow:hidden;
    font-family: Arial, sans-serif;
}

.label{
    width:50mm;
    height:25mm;
    padding:2mm 3mm;
    box-sizing:border-box;
}

/* Top row */
.top-row{
    display:flex;
    justify-content:space-between;
    font-size:9pt;
    font-weight:bold;
}

/* Barcode font */
@font-face {
    font-family: 'Barcode39';
    src: url('../assets/fonts/code39.otf') format('opentype');
}

/* Smaller barcode height */
.barcode{
    font-family:'Barcode39';
    font-size:8px;        /* REDUCED from 28px */
    text-align:center;
    margin-top:2mm;
    letter-spacing:1px;    /* Reduced spacing */
    line-height:8px;
}

.barcode-text{
    text-align:center;
    font-size:8pt;
    margin-top:1mm;
}

</style>
</head>

<body onload="window.print()">

<div class="label">

    <div class="top-row">
        <div><?= htmlspecialchars($name) ?></div>
        <div>Rs <?= $price ?></div>
    </div>

    <!-- Code39 requires * at start and end -->
    <div class="barcode">
        *<?= $barcode ?>*
    </div>

</div>

</body>
</html>

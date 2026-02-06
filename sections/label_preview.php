<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)$_GET['id'];

$stmt = $imwp_conn->prepare("SELECT name, barcode, sale_price FROM imwp_products WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$product){
    die("Invalid Product");
}

$name = $product['name'];
$barcode = $product['barcode'];
$price = number_format($product['sale_price'],2);
?>

<div class="label-preview-wrapper">
    <?php include 'label_template.php'; ?>
</div>

<div class="text-center mt-3">
    <button class="btn btn-dark btn-sm" onclick="printLabel(<?= $id ?>)">
        Print Label
    </button>
</div>

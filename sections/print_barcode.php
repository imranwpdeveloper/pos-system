<?php
require_once "config/db.php";

$id = (int)$_GET['id'];

$sql = "SELECT * FROM imwp_products WHERE id=?";
$stmt = $imwp_conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if(!$product){
    die("Invalid Product");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Barcode</title>
<style>
body{
    font-family:Arial;
    text-align:center;
}
.tag{
    width:250px;
    border:1px solid #000;
    padding:10px;
    margin:auto;
}
.barcode{
    font-size:32px;
    letter-spacing:4px;
}
</style>
</head>
<body onload="window.print()">

<div class="tag">
    <h4><?= htmlspecialchars($product['name']) ?></h4>
    <div class="barcode">
        *<?= $product['barcode'] ?>*
    </div>
    <p>Price: <?= $product['sale_price'] ?></p>
</div>

</body>
</html>

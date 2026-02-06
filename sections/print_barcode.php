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

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Print Label</title>

<link rel="stylesheet" href="../assets/css/theme.css">
<style>
	html, body{
    width:50mm;
    height:25mm;
    margin:0;
    padding:0;
    overflow:hidden;
}

</style>
</head>

<body onload="window.print();">

<?php include 'label_template.php'; ?>

</body>
</html>

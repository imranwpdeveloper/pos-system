<?php
require_once "config/db.php";

$sql = "SELECT
        p.id,
        p.barcode,
        p.name,
        c.name as category,
        s.name as subcategory,
        b.name as brand,
        p.stock,
        p.sale_price,
        p.status
        FROM imwp_products p
        LEFT JOIN imwp_categories c ON p.category_id=c.id
        LEFT JOIN imwp_subcategories s ON p.subcategory_id=s.id
        LEFT JOIN imwp_brands b ON p.brand_id=b.id
        ORDER BY p.id DESC";

$result = $imwp_conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Product List</title>
<style>
body{font-family:Arial;}
table{width:100%;border-collapse:collapse;}
th,td{border:1px solid #000;padding:5px;font-size:12px;}
th{background:#eee;}
</style>
</head>
<body onload="window.print()">

<h2>Product List</h2>

<table>
<tr>
<th>ID</th>
<th>Barcode</th>
<th>Name</th>
<th>Category</th>
<th>Subcategory</th>
<th>Brand</th>
<th>Stock</th>
<th>Sale</th>
<th>Status</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<?php foreach($row as $col): ?>
<td><?= $col ?></td>
<?php endforeach; ?>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>

<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/company.php';

/* =========================
   UPDATE PRODUCT
========================= */
if(isset($_POST['update_product'])){

    $stmt = $imwp_conn->prepare("
        UPDATE imwp_products SET
        name=?,
        barcode=?,
        category_id=?,
        subcategory_id=?,
        brand_id=?,
        stock=?,
        main_unit=?,
        sub_unit=?,
        sub_unit_size=?,
        purchase_price=?,
        sale_price=?,
        alert_level=?,
        status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssiiisssdddssi",
        $_POST['edit_name'],
        $_POST['edit_barcode'],
        $_POST['edit_category'],
        $_POST['edit_subcategory'],
        $_POST['edit_brand'],
        $_POST['edit_stock'],
        $_POST['edit_main_unit'],
        $_POST['edit_sub_unit'],
        $_POST['edit_sub_unit_size'],
        $_POST['edit_purchase_price'],
        $_POST['edit_sale_price'],
        $_POST['edit_alert_level'],
        $_POST['edit_status'],
        $_POST['edit_id']
    );

    if($stmt->execute()){
        setFlash("Product updated successfully");
    } else {
        setFlash("Update failed: ".$stmt->error,"danger");
    }

    $stmt->close();
    header("Location: products.php#list");
    exit;
}

require_once "includes/helpers.php";
require_once "lib/fpdf/fpdf.php";

session_start();

/* =========================
   FLASH MESSAGE
========================= */
function setFlash($msg,$type="success"){
    $_SESSION['flash'] = ["msg"=>$msg,"type"=>$type];
}
function showFlash(){
    if(isset($_SESSION['flash'])){
        $f = $_SESSION['flash'];
        echo "<div class='alert alert-{$f['type']} mb-3'>{$f['msg']}</div>";
        unset($_SESSION['flash']);
    }
}

/* =========================
   EXPORT COLUMNS
========================= */
$exportColumns = [
    'barcode' => 'Barcode',
    'name' => 'Product Name',
    'category' => 'Category',
    'subcategory' => 'Subcategory',
    'brand' => 'Brand',
    'stock' => 'Stock',
    'purchase_price' => 'Purchase Price',
    'sale_price' => 'Sale Price',
    'main_unit' => 'Main Unit',
    'sub_unit' => 'Sub Unit',
    'sub_unit_size' => 'Sub Unit Size',
    'alert_level' => 'Alert Level',
    'status' => 'Status'
];

/* =========================
   COMMON EXPORT QUERY
========================= */
$exportSQL = "
SELECT
p.barcode,
p.name,
c.name as category,
s.name as subcategory,
b.name as brand,
p.stock,
p.purchase_price,
p.sale_price,
p.main_unit,
p.sub_unit,
p.sub_unit_size,
p.alert_level,
p.status
FROM imwp_products p
LEFT JOIN imwp_categories c ON p.category_id=c.id
LEFT JOIN imwp_subcategories s ON p.subcategory_id=s.id
LEFT JOIN imwp_brands b ON p.brand_id=b.id
ORDER BY p.id DESC
";

/* =========================
   CSV EXPORT (UNCHANGED)
========================= */
if(isset($_GET['export']) && $_GET['export']=="csv"){

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=products.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, array_values($exportColumns));

    $result = $imwp_conn->query($exportSQL);
    while($row = $result->fetch_assoc()){
        fputcsv($output, array_values($row));
    }

    fclose($output);
    exit;
}

/* =========================
   PDF EXPORT (IMPROVED HEADER)
========================= */
if(isset($_GET['export']) && $_GET['export']=="pdf"){

    ob_clean();

    class ProductPDF extends FPDF {

        function Header() {

            global $company;

            // Centered Logo
            if(!empty($company['logo']) && file_exists($company['logo'])){
                $this->Image($company['logo'], 130, 8, 25);
                $this->Ln(15);
            } else {
                $this->Ln(10);
            }

            // Company Name
            $this->SetFont('Arial','B',14);
            $this->Cell(0,6,$company['name'],0,1,'C');

            // Address
            $this->SetFont('Arial','',9);
            $this->Cell(0,5,$company['address'],0,1,'C');

            // Contact
            $this->Cell(0,5,"Phone: ".$company['phone']." | ".$company['website'],0,1,'C');

            $this->Ln(3);

            // Report Title
            $this->SetFont('Arial','B',12);
            $this->Cell(0,7,'Product List Report',0,1,'C');

            $this->SetFont('Arial','',8);
            $this->Cell(0,5,'Generated on: '.date("d-m-Y h:i A"),0,1,'C');

            $this->Ln(6);
        }
    }

    $pdf = new ProductPDF('L','mm','A4');
    $pdf->AddPage();

    $pdf->SetFont('Arial','B',8);
    $columnWidth = 270 / count($exportColumns);

    foreach($exportColumns as $title){
        $pdf->Cell($columnWidth,7,$title,1);
    }
    $pdf->Ln();

    $pdf->SetFont('Arial','',8);
    $result = $imwp_conn->query($exportSQL);

    while($row = $result->fetch_assoc()){
        foreach($row as $cell){
            $pdf->Cell($columnWidth,6,substr($cell,0,20),1);
        }
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}

/* =========================
   PRINT VIEW (IMPROVED HEADER)
========================= */
if(isset($_GET['print']) && $_GET['print']=="products"){
?>
<html>
<head>
<title>Print Products</title>
<style>
body { font-family: Arial; font-size:12px; }
table { width:100%; border-collapse: collapse; margin-top:10px; }
th, td { border:1px solid #000; padding:4px; }
th { background:#eee; }
.print-header { text-align:center; margin-bottom:15px; }
.print-header img { margin-bottom:5px; }
</style>
</head>
<body onload="window.print()">

<div class="print-header">

<?php if(!empty($company['logo']) && file_exists($company['logo'])): ?>
    <img src="<?= $company['logo'] ?>" height="60"><br>
<?php endif; ?>

<strong style="font-size:18px;">
    <?= $company['name'] ?>
</strong><br>

<?= $company['address'] ?><br>
Phone: <?= $company['phone'] ?> |
<?= $company['website'] ?><br>

<small>
    Generated on: <?= date("d-m-Y h:i A") ?>
</small>

<hr style="margin:8px 0;">
<strong>Product List Report</strong>

</div>

<table>
<tr>
<?php foreach($exportColumns as $title){ ?>
<th><?= $title ?></th>
<?php } ?>
</tr>

<?php
$result = $imwp_conn->query($exportSQL);
while($row = $result->fetch_assoc()){
    echo "<tr>";
    foreach($row as $cell){
        echo "<td>".htmlspecialchars($cell)."</td>";
    }
    echo "</tr>";
}
?>
</table>

</body>
</html>
<?php
exit;
}

/* =========================
   IMPORT PRODUCTS (UNCHANGED)
========================= */
if(isset($_POST['import_products'])){

    if(isset($_FILES['import_file']) && $_FILES['import_file']['error']==0){

        $file = fopen($_FILES['import_file']['tmp_name'], 'r');
        fgetcsv($file);

        $imported = 0;
        $skipped = 0;

        while(($data = fgetcsv($file)) !== FALSE){

            $barcode = trim($data[0] ?? '');
            $name = trim($data[1] ?? '');
            $categoryName = trim($data[2] ?? '');

            if($barcode=='' || $name=='' || $categoryName==''){
                $skipped++;
                continue;
            }

            $catRes = $imwp_conn->prepare("SELECT id FROM imwp_categories WHERE name=? LIMIT 1");
            $catRes->bind_param("s",$categoryName);
            $catRes->execute();
            $catResult = $catRes->get_result();
            $catRow = $catResult->fetch_assoc();
            $catId = $catRow['id'] ?? null;
            $catRes->close();

            if(!$catId){
                $skipped++;
                continue;
            }

            $check = $imwp_conn->prepare("SELECT id FROM imwp_products WHERE barcode=?");
            $check->bind_param("s",$barcode);
            $check->execute();
            $check->store_result();

            if($check->num_rows > 0){
                $skipped++;
                $check->close();
                continue;
            }
            $check->close();

            $stmt = $imwp_conn->prepare("
                INSERT INTO imwp_products
                (barcode,name,category_id,status)
                VALUES (?,?,?,?)
            ");

            $status = 'active';
            $stmt->bind_param("ssis",$barcode,$name,$catId,$status);
            $stmt->execute();
            $stmt->close();

            $imported++;
        }

        fclose($file);
        setFlash("Import Completed. Imported: $imported | Skipped: $skipped");
    }

    header("Location: products.php");
    exit;
}

/* =========================
   DELETE
========================= */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $imwp_conn->prepare("DELETE FROM imwp_products WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php#list");
    exit;
}

/* =========================
   TOGGLE STATUS
========================= */
if(isset($_GET['toggle'])){
    $id = (int)$_GET['toggle'];
    $stmt = $imwp_conn->prepare("
        UPDATE imwp_products
        SET status = IF(status='active','inactive','active')
        WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php#list");
    exit;
}

/* =========================
   PAGE UI
========================= */
include "includes/header.php";
?>

<div class="container-fluid app-wrapper py-4">

<?php showFlash(); ?>

<div class="row g-4 mb-4">
    <div class="col-xl-4">
        <?php include "sections/product_meta.php"; ?>
    </div>
    <div class="col-xl-8">
        <?php include "sections/product_form.php"; ?>
    </div>
</div>

<div class="card app-card" id="list">
<div class="card-header d-flex justify-content-between align-items-center">

<h6 class="mb-0">Product List</h6>

<div class="d-flex gap-2">

<a href="products.php?export=csv" class="btn btn-success btn-sm">
    <i class="bi bi-file-earmark-spreadsheet"></i> CSV Export
</a>

<a href="products.php?export=pdf" class="btn btn-danger btn-sm">
    <i class="bi bi-file-earmark-pdf"></i> PDF Export
</a>

<a href="products.php?print=products" target="_blank" class="btn btn-dark btn-sm">
    <i class="bi bi-printer"></i>
</a>

<form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
<div class="d-flex gap-2 align-items-center">

<input type="file" name="import_file" class="form-control form-control-sm" required>

<button name="import_products" class="btn btn-primary btn-sm">
<i class="bi bi-upload"></i>
</button>

</div>
</form>

</div>
</div>

<div class="card-body">
<?php include "sections/product_list.php"; ?>
</div>
</div>
</div>

<?php include "sections/product_popup.php"; ?>
<script>
window.generateBarcode = function(fieldId = 'barcode') {
    const timestamp = Date.now().toString();
    const randomDigit = Math.floor(Math.random() * 10);
    const barcode = timestamp.slice(-11) + randomDigit;

    const field = document.getElementById(fieldId);
    if (field) {
        field.value = barcode;
    }
};
</script>
<!-- LABEL PREVIEW MODAL -->
<div class="modal fade" id="labelModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h6 class="modal-title">Label Preview</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="labelPreviewContent">
        Loading...
      </div>

    </div>
  </div>
</div>

<script>
function openLabelPreview(id){
    fetch('sections/label_preview.php?id=' + id)
    .then(res => res.text())
    .then(data => {
        document.getElementById('labelPreviewContent').innerHTML = data;
        new bootstrap.Modal(document.getElementById('labelModal')).show();
    });
}

function printLabel(id){
    window.open('sections/print_barcode.php?id=' + id, '_blank');
}
</script>
<?php include "includes/footer.php"; ?>

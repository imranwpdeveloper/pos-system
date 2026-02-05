<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/db.php";

/* =====================================================
   EXPORT LOW STOCK CSV
===================================================== */
if (isset($_GET['export']) && $_GET['export'] == "csv") {

    ob_clean();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=low_stock_report.csv');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // Report Heading
    fputcsv($output, ['LOW STOCK REPORT']);
    fputcsv($output, ['Generated on: ' . date("d-m-Y H:i:s")]);
    fputcsv($output, []); // empty line

    // Table Headers
    fputcsv($output, [
        'ID',
        'Barcode',
        'Product Name',
        'Category',
        'Brand',
        'Current Stock',
        'Alert Level',
        'Status'
    ]);

    $sql = "
        SELECT p.id, p.barcode, p.name,
               IFNULL(c.name,'') as category,
               IFNULL(b.name,'') as brand,
               p.stock, p.alert_level, p.status
        FROM imwp_products p
        LEFT JOIN imwp_categories c ON c.id = p.category_id
        LEFT JOIN imwp_brands b ON b.id = p.brand_id
        WHERE p.alert_level > 0
        AND p.stock <= p.alert_level
        ORDER BY p.stock ASC
    ";

    $result = $imwp_conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['id'],
                $row['barcode'],
                $row['name'],
                $row['category'],
                $row['brand'],
                $row['stock'],
                $row['alert_level'],
                strtoupper($row['status'])
            ]);
        }
    }

    fclose($output);
    exit;
}


/* =====================================================
   EXPORT LOW STOCK PDF
===================================================== */
if (isset($_GET['export']) && $_GET['export'] == "pdf") {

    require_once "lib/fpdf/fpdf.php";

    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'Low Stock Report',0,1,'C');
            $this->SetFont('Arial','',10);
            $this->Cell(0,6,'Generated on: '.date("d-m-Y H:i:s"),0,1,'C');
            $this->Ln(5);
        }
    }

    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',9);

    // Table Header
    $pdf->Cell(10,8,'ID',1);
    $pdf->Cell(25,8,'Barcode',1);
    $pdf->Cell(35,8,'Name',1);
    $pdf->Cell(25,8,'Category',1);
    $pdf->Cell(25,8,'Brand',1);
    $pdf->Cell(20,8,'Stock',1);
    $pdf->Cell(20,8,'Alert',1);
    $pdf->Cell(20,8,'Status',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',8);

    $sql = "
        SELECT p.id, p.barcode, p.name,
               IFNULL(c.name,'') as category,
               IFNULL(b.name,'') as brand,
               p.stock, p.alert_level, p.status
        FROM imwp_products p
        LEFT JOIN imwp_categories c ON c.id = p.category_id
        LEFT JOIN imwp_brands b ON b.id = p.brand_id
        WHERE p.alert_level > 0
        AND p.stock <= p.alert_level
        ORDER BY p.stock ASC
    ";

    $result = $imwp_conn->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {

            $pdf->Cell(10,8,$row['id'],1);
            $pdf->Cell(25,8,$row['barcode'],1);
            $pdf->Cell(35,8,substr($row['name'],0,18),1);
            $pdf->Cell(25,8,substr($row['category'],0,12),1);
            $pdf->Cell(25,8,substr($row['brand'],0,12),1);
            $pdf->Cell(20,8,$row['stock'],1);
            $pdf->Cell(20,8,$row['alert_level'],1);
            $pdf->Cell(20,8,strtoupper($row['status']),1);
            $pdf->Ln();
        }
    }

    $pdf->Output('D','low_stock_report.pdf');
    exit;
}


/* =====================================================
   NORMAL PAGE VIEW
===================================================== */
include "includes/header.php";
?>

<div class="container-fluid app-wrapper py-4">
    <?php include "sections/low_stock.php"; ?>
</div>

<?php include "includes/footer.php"; ?>

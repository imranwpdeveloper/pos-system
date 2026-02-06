<?php
require_once __DIR__ . '/company.php';

/* ===============================
   CSV HEADER
=================================*/
function csvReportHeader($output, $title) {
    global $company;

    fputcsv($output, [$company['name']]);
    fputcsv($output, [$company['address']]);
    fputcsv($output, ["Phone: ".$company['phone']." | ".$company['website']]);
    fputcsv($output, []);
    fputcsv($output, [$title]);
    fputcsv($output, ['Generated on: '.date("d-m-Y H:i:s")]);
    fputcsv($output, []);
}

/* ===============================
   PDF HEADER
=================================*/
function pdfReportHeader($pdf, $title) {
    global $company;

    // Set initial Y position
    $pdf->SetY(8);

    // Logo (centered properly)
    if (!empty($company['logo']) && file_exists($company['logo'])) {
        $pdf->Image($company['logo'], 140, 8, 20); // better centered for landscape
        $pdf->Ln(8); // only one controlled spacing after logo
    } else {
        $pdf->Ln(6);
    }

    // Company Name
    $pdf->SetFont('Arial','B',13);
    $pdf->Cell(0,6,$company['name'],0,1,'C');

    // Address
    $pdf->SetFont('Arial','',9);
    $pdf->Cell(0,5,$company['address'],0,1,'C');
    $pdf->Cell(0,5,
        "Phone: ".$company['phone']." | ".$company['website'],
        0,1,'C'
    );

    $pdf->Ln(2);

    // Report Title
    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(0,6,$title,0,1,'C');

    $pdf->SetFont('Arial','',8);
    $pdf->Cell(0,5,'Generated on: '.date("d-m-Y H:i:s"),0,1,'C');

    $pdf->Ln(4);
}


/* ===============================
   HTML PRINT HEADER
=================================*/
function htmlReportHeader($title) {
    global $company;
?>
<div class="print-report-header text-center mb-3">

    <?php if (!empty($company['logo']) && file_exists($company['logo'])): ?>
        <img src="<?= $company['logo'] ?>" height="60"><br>
    <?php endif; ?>

    <h5 class="mb-1"><?= $company['name'] ?></h5>

    <small>
        <?= $company['address'] ?><br>
        Phone: <?= $company['phone'] ?> |
        <?= $company['website'] ?><br>
        Generated on: <?= date("d-m-Y H:i:s") ?>
    </small>

    <hr>
    <strong><?= $title ?></strong>
</div>
<?php
}

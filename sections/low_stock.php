<?php
// LOW STOCK QUERY
$sql = "
SELECT p.*, c.name AS category
FROM imwp_products p
LEFT JOIN imwp_categories c ON c.id = p.category_id
WHERE p.stock <= p.alert_level
ORDER BY p.stock ASC
";

$result = $imwp_conn->query($sql);

// EXPORT CSV
if(isset($_GET['export']) && $_GET['export'] == 'lowstock'){
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=low_stock_report.csv');

    $output = fopen("php://output","w");

    fputcsv($output, [
        "ID","Barcode","Name","Category",
        "Stock","Alert Level","Status"
    ]);

    $export = $imwp_conn->query($sql);
    while($row = $export->fetch_assoc()){
        fputcsv($output, [
            $row['id'],
            $row['barcode'],
            $row['name'],
            $row['category'],
            $row['stock'],
            $row['alert_level'],
            $row['status']
        ]);
    }
    fclose($output);
    exit;
}
?>

<div class="card app-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Low Stock Products</h5>
        <div class="d-flex gap-2">
            <a href="low_stock.php?export=csv" class="btn btn-success">
    <i class="bi bi-file-earmark-excel"></i> Export CSV
</a>
<a href="low_stock.php?export=pdf" class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i> Export PDF
</a>
            <button onclick="printLowStock()" class="btn btn-dark btn-sm">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <div class="card-body" id="lowStockPrintArea">

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Barcode</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Alert Level</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if($result->num_rows > 0){
                    $i = 1;
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                            <td>{$i}</td>
                            <td>{$row['barcode']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['category']}</td>
                            <td class='text-danger fw-bold'>{$row['stock']}</td>
                            <td>{$row['alert_level']}</td>
                            <td>{$row['status']}</td>
                        </tr>";
                        $i++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No low stock products</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
function printLowStock(){
    var content = document.getElementById("lowStockPrintArea").innerHTML;
    var win = window.open('', '', 'height=800,width=1000');
    win.document.write('<html><head><title>Low Stock Report</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('</head><body>');
    win.document.write('<h3 class="mb-3">Low Stock Report</h3>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}
</script>

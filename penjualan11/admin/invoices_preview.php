<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cek apakah ada parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invoice ID invalid.");
}

$id = intval($_GET['id']);

// Ambil data invoice beserta info quotation dan customer
$query = "
    SELECT i.*, q.number AS quotation_number, c.name AS customer_name, c.address AS customer_address, c.phone AS customer_phone
    FROM invoices i
    LEFT JOIN quotations q ON i.quotation_id = q.id
    LEFT JOIN customers c ON q.customer_id = c.id
    WHERE i.id = $id
";
$result = mysqli_query($conn, $query);
if (!$result) die("Error: " . mysqli_error($conn));

$invoice = mysqli_fetch_assoc($result);
if (!$invoice) die("Invoice not found.");

// Ambil item invoice (jika ada tabel invoice_items)
$items = [];
$itemQuery = "SELECT * FROM invoice_items WHERE invoice_id = $id";
$itemResult = mysqli_query($conn, $itemQuery);
if ($itemResult) {
    while($row = mysqli_fetch_assoc($itemResult)) {
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice Preview - <?= htmlspecialchars($invoice['number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="p-4">

<div class="container border p-4">
    <div class="d-flex justify-content-between mb-4">
        <h2>Invoice</h2>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">Print</button>
            <a href="invoices.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="mb-4">
        <strong>Invoice Number:</strong> <?= htmlspecialchars($invoice['number']) ?><br>
        <strong>Quotation Number:</strong> <?= htmlspecialchars($invoice['quotation_number']) ?><br>
        <strong>Date:</strong> <?= date('d M Y', strtotime($invoice['date'])) ?><br>
        <strong>Due Date:</strong> <?= date('d M Y', strtotime($invoice['due_date'])) ?><br>
        <strong>Status:</strong> <?= htmlspecialchars($invoice['status']) ?><br>
        <strong>Payment Terms:</strong> <?= htmlspecialchars($invoice['payment_terms']) ?><br>
        <strong>PO Number:</strong> <?= htmlspecialchars($invoice['po_number']) ?><br>
        <strong>Notes:</strong> <?= nl2br(htmlspecialchars($invoice['notes'])) ?>
    </div>

    <div class="mb-4">
        <h5>Customer Information</h5>
        <p>
            <strong>Name:</strong> <?= htmlspecialchars($invoice['customer_name']) ?><br>
            <strong>Address:</strong> <?= htmlspecialchars($invoice['customer_address']) ?><br>
            <strong>Phone:</strong> <?= htmlspecialchars($invoice['customer_phone']) ?>
        </p>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($items as $item): 
                $totalItem = $item['quantity'] * $item['price'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($item['description']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>Rp <?= number_format($item['price'],2,',','.') ?></td>
                <td>Rp <?= number_format($totalItem,2,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" class="text-end"><strong>Total</strong></td>
                <td>Rp <?= number_format($invoice['total'],2,',','.') ?></td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>

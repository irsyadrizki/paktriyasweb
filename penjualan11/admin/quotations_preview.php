<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID penawaran
$id = intval($_GET['id']);
if (!$id) die("ID penawaran tidak valid.");

// Ambil data quotation + customer info (termasuk PIC)
$stmt = $conn->prepare("
    SELECT q.*, 
           c.name AS customer_name, c.address AS customer_address, c.phone AS customer_phone, c.email AS customer_email,
           c.pic_name, c.pic_phone, c.pic_email,
           u.fullname AS sales_name, u.email AS sales_email, u.phone AS sales_phone
    FROM quotations q
    LEFT JOIN customers c ON q.customer_id = c.id
    LEFT JOIN users u ON q.sales_id = u.id
    WHERE q.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$quotation = $stmt->get_result()->fetch_assoc();

if (!$quotation) die("Data tidak ditemukan.");

// Ambil item quotation
$stmt_items = $conn->prepare("
    SELECT qi.*, p.name AS product_name, p.code AS product_code, p.description AS product_desc
    FROM quotation_items qi
    LEFT JOIN products p ON qi.product_id = p.id
    WHERE qi.quotation_id = ?
");
$stmt_items->bind_param("i", $id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Quotation <?= htmlspecialchars($quotation['number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-size: 11px; 
            background-color: #f0f0f0; 
            margin: 0; 
            padding: 5px; 
        }
        .a4-container { 
            width: 210mm; 
            margin: 0 auto; 
            background: #fff; 
            padding: 5mm 8mm; 
            box-shadow: 0 0 5px rgba(0,0,0,0.1); 
        }
        .table, .table th, .table td { 
            border: none !important; 
            font-size: 11px; 
            line-height: 1.2; 
        }
        .table thead th { 
            border-bottom: 1px solid #000 !important; 
        }
        .table tfoot th { 
            border-top: 1px solid #000 !important; 
        }
        .description-edit { 
            cursor: pointer; 
            color: #007bff; 
        }
        .description-edit:hover { 
            text-decoration: underline; 
        }
        .quotation-header { 
            margin-top: -15px; 
        }

        /* Layout baru untuk info quotation */
        .quotation-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .customer-info {
            width: 65%;
        }

        .quotation-details {
            width: 32%;
            padding: 0;
            text-align: right;
            margin-right: -20px;
        }

        .detail-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .detail-label {
            font-weight: bold;
            min-width: 50px;
            max-width: 50px;
            text-align: left;
            margin-right: 5px;
            white-space: nowrap;
        }

        .detail-value {
            min-width: 140px;
            max-width: 140px;
            text-align: left;
            word-wrap: break-word;
            overflow-wrap: break-word;
            font-weight: normal;
        }

        .created-by-sistem {
            position: fixed;
            bottom: 15mm;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            color: #666;
            font-style: italic;
            z-index: 1000;
        }

        @media print {
            @page { size: A4; margin: 5mm; }
            body { background: #fff; padding: 0; }
            .a4-container { width: 100%; box-shadow: none; padding: 5mm; }
            .btn, .description-edit { display: none !important; }
            .quotation-header { margin-top: -25px; }
            .quotation-details {
                margin-right: -15px;
            }
            .detail-value {
                word-wrap: break-word;
                max-width: 140px;
            }
            .created-by-sistem {
                position: fixed;
                bottom: 15mm;
                left: 50%;
                transform: translateX(-50%);
            }
        }
    </style>
</head>
<body>
<div class="a4-container">

<!-- Header Perusahaan dengan Logo -->
<div class="row mb-4 align-items-center">
    <div class="col-3 text-start">
        <img src="../assets/logo.png" alt="Logo" style="max-width:130px;">
    </div>
    <div class="col-9 text-end" style="padding-right:20px;">
        <h3 class="fw-bold mb-1" style="font-size:22px;">PT. TRISURYA SOLUSINDO UTAMA</h3>
        <p class="mb-2" style="font-size:16px;">WEIGHING SOLUTIONS & SYSTEM INTEGRATOR</p>
        <p class="mb-0">Head Office: JL.Ciliwung 6 No.66, Lippo Cikarang, Bekasi Jawa Barat</p>
        <p class="mb-0">Marketing Office: Jl. Citarik Raya No.26 Jatireja, Bekasi - Jawa Barat</p>
        <p class="mb-0">Hotline: 0821-2360-2409 | Phone: 021-5692 7540</p>
        <p class="mb-0">Email: info@trisuryasolusindo.com | www.trisuryasolusindo.com</p>
    </div>
</div>
<hr>

<!-- Data Customer & Quotation -->
<div class="quotation-info">
    <!-- Info Customer -->
    <div class="customer-info">
        <p class="mb-1"><strong>To:</strong> <?= htmlspecialchars($quotation['customer_name']) ?></p>
        <p class="mb-1"><strong>Attn:</strong> <?= htmlspecialchars($quotation['pic_name'] ?? '-') ?></p>
        <p class="mb-1"><strong>Address:</strong> <?= htmlspecialchars($quotation['customer_address']) ?></p>
    </div>

    <!-- Info Quotation (Quotation, Date, Email) -->
    <div class="quotation-details">
        <div class="detail-row">
            <div class="detail-label">Quotation:</div>
            <div class="detail-value"><?= htmlspecialchars($quotation['number']) ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Date:</div>
            <div class="detail-value"><?= date('d F Y', strtotime($quotation['date'])) ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Email:</div>
            <div class="detail-value"><?= htmlspecialchars($quotation['pic_email'] ?? '-') ?></div>
        </div>
    </div>
</div>

<!-- Tabel Items -->
<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th style="width:5%;">No</th>
            <th>Description</th>
            <th style="width:15%;">Price</th>
            <th style="width:8%;">Disc%</th>
            <th style="width:8%;">Qty</th>
            <th style="width:15%;">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1; 
        $grand_total = 0;
        while ($row = $items->fetch_assoc()):
            $total_item = ($row['price'] * $row['quantity']) - (($row['price'] * $row['quantity']) * ($row['discount'] / 100));
            $grand_total += $total_item;
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <strong><?= htmlspecialchars($row['product_name']) ?></strong><br>
                <?= nl2br(htmlspecialchars($row['product_desc'] ?? '')) ?>
                <?php if ($row['kan_price'] > 0): ?>
                    <br><em>(Include KAN Certificate)</em>
                <?php endif; ?>
            </td>
            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
            <td><?= $row['discount'] ?>%</td>
            <td><?= $row['quantity'] ?></td>
            <td>Rp <?= number_format($total_item, 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" class="text-end">Grand Total:</th>
            <th>Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>

<!-- Note -->
<?php if (!empty($quotation['note'])): ?>
    <h6 class="mt-4">Note:</h6>
    <p><?= nl2br(htmlspecialchars($quotation['note'])) ?></p>
<?php endif; ?>

<!-- Terms & Conditions -->
<h6 class="mt-4">Terms & Conditions:</h6>
<ol>
    <li>PRICE : Franco Jabodetabek, Exclude VAT</li>
    <li>TERM of PAYMENT : <?= htmlspecialchars($quotation['payment_term']) ?></li>
    <li>WARRANTY : 1 Years new unit & 3 Months service/sparepart</li>
    <li>VALIDITY : 30days</li>
    <li>DELIVERY : Schedule, Max 2 weeks after PO if ready stock</li>
</ol>

<!-- Tanda Tangan -->
<div class="mt-5">
    <p class="mb-2">Best Regards,</p>
    <p class="m-0"><strong><?= htmlspecialchars($quotation['sales_name']) ?></strong></p>
    <p class="m-0"><?= htmlspecialchars($quotation['sales_email']) ?></p>
    <p class="m-0"><?= htmlspecialchars($quotation['sales_phone'] ?? '-') ?></p>
</div>

<!-- Tombol -->
<a href="quotations.php" class="btn btn-secondary">Kembali</a>
<button class="btn btn-primary" onclick="window.print()">Cetak PDF</button>

<!-- Text Generate By System -->
<div class="created-by-sistem">
    GENERATED BY SYSTEM
</div>

</div> <!-- tutup .a4-container -->
</body>
</html>
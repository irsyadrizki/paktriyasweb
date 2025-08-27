<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari form
$quotation_id   = intval($_POST['quotation_id']);
$payment_terms  = $_POST['payment_terms'] ?? '';
$due_date       = $_POST['due_date'] ?? '';
$po_number      = $_POST['po_number'] ?? '';
$notes          = $_POST['notes'] ?? '';
$non_vat        = isset($_POST['non_vat']) ? 1 : 0;
$is_partial     = isset($_POST['is_partial']) ? 1 : 0;
$percentage     = isset($_POST['percentage']) ? floatval($_POST['percentage']) : 0;
$nominal        = isset($_POST['nominal']) ? floatval($_POST['nominal']) : 0;

// Validasi dasar
if (!$quotation_id || !$due_date) {
    die("Quotation dan Due Date harus diisi.");
}

// Ambil total quotation & sudah ditagih
$quotation = mysqli_fetch_assoc(mysqli_query($conn, "SELECT total, (SELECT IFNULL(SUM(total),0) FROM invoices WHERE quotation_id=$quotation_id) AS total_invoiced FROM quotations WHERE id=$quotation_id"));
if (!$quotation) die("Quotation tidak ditemukan.");

$remaining = $quotation['total'] - $quotation['total_invoiced'];

// Hitung total invoice
if ($is_partial) {
    if ($percentage > 0) {
        $total = $quotation['total'] * ($percentage / 100);
    } elseif ($nominal > 0) {
        $total = $nominal;
    } else {
        die("Masukkan Persentase atau Nominal untuk tagihan sebagian.");
    }
    if ($total > $remaining) $total = $remaining; // Tidak boleh lebih dari sisa tagihan
} else {
    $total = $remaining;
}

// Generate nomor invoice (format: I-TSU-YYYY-xxx)
$year_prefix = date('Y');
$last_invoice = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT number 
    FROM invoices 
    WHERE number LIKE 'I-TSU-$year_prefix-%' 
    ORDER BY id DESC 
    LIMIT 1
"));

if ($last_invoice) {
    // Ambil 3 digit terakhir setelah strip
    $last_number = intval(substr($last_invoice['number'], -3)) + 1;
} else {
    $last_number = 1;
}

$invoice_number = 'I-TSU-' . $year_prefix . '-' . str_pad($last_number, 3, '0', STR_PAD_LEFT);

// Simpan ke DB
$stmt = $conn->prepare("INSERT INTO invoices (number, quotation_id, date, due_date, payment_terms, po_number, notes, non_vat, total, status) VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?, 'Belum Bayar')");
$stmt->bind_param("sissssdi", $invoice_number, $quotation_id, $due_date, $payment_terms, $po_number, $notes, $non_vat, $total);

if ($stmt->execute()) {
    header("Location: invoices.php?success=1");
    exit;
} else {
    die("Error: " . $stmt->error);
}

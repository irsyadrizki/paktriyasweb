<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari form
$id          = intval($_POST['id']);
$customer_id = $_POST['customer_id'];
$note        = $_POST['note'] ?? '';
$items       = json_decode($_POST['items'], true);

// Validasi data
if (!$id || !$customer_id || empty($items)) {
    die("Data tidak lengkap.");
}

// Ambil data quotation lama
$stmt_old = $conn->prepare("SELECT * FROM quotations WHERE id = ?");
$stmt_old->bind_param("i", $id);
$stmt_old->execute();
$old_q = $stmt_old->get_result()->fetch_assoc();
if (!$old_q) die("Penawaran tidak ditemukan.");

// Ambil payment_term lama jika form kosong
$payment_term = trim($_POST['payment_term'] ?? '');
if ($payment_term === '') {
    $payment_term = $old_q['payment_term'];
}

// Ambil sales_id dari username login
$stmt_user = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt_user->bind_param("s", $_SESSION['username']);
$stmt_user->execute();
$sales_id = $stmt_user->get_result()->fetch_assoc()['id'] ?? 0;

// Hitung total penawaran baru
$total = 0;
foreach ($items as $it) {
    $total += $it['total'];
}

// Tentukan nomor revisi baru
$old_number = $old_q['number']; // contoh: Q-TSU-202508-074 atau Q-TSU-202508-074 R1

if (strpos($old_number, ' R') !== false) {
    $parts = explode(' R', $old_number);
    $base_number = $parts[0];
} else {
    $base_number = $old_number;
}

$result_rev = $conn->query("SELECT number FROM quotations WHERE number LIKE '{$base_number} R%' ORDER BY id DESC LIMIT 1");
$last_rev = $result_rev->fetch_assoc()['number'] ?? null;

if ($last_rev) {
    $rev_num = intval(explode('R', $last_rev)[1]) + 1;
} else {
    $rev_num = 1;
}

$new_number = $base_number . ' R' . $rev_num;

// ✅ Update status quotation lama menjadi Revised
$upd = $conn->prepare("UPDATE quotations SET status = 'Revised' WHERE id = ?");
$upd->bind_param("i", $id);
$upd->execute();

// Simpan revisi baru ke quotations
$stmt_q = $conn->prepare("INSERT INTO quotations 
    (number, customer_id, sales_id, date, status, revision, payment_term, total, note) 
    VALUES (?, ?, ?, ?, 'Open', ?, ?, ?, ?)");
$today = date('Y-m-d');
$stmt_q->bind_param("siisisss", $new_number, $customer_id, $sales_id, $today, $rev_num, $payment_term, $total, $note);

if ($stmt_q->execute()) {
    $quotation_id = $stmt_q->insert_id;

    // Simpan detail items
    $stmt_item = $conn->prepare("INSERT INTO quotation_items 
        (quotation_id, product_id, quantity, price, discount, kan_price) 
        VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($items as $it) {
        $product_id = $it['product_id'];
        $qty        = $it['qty'];
        $price      = $it['harga'];
        $disc       = $it['disc'];
        $kan_price  = $it['kan_price'] ?? 0;

        $stmt_item->bind_param("iiiddi", $quotation_id, $product_id, $qty, $price, $disc, $kan_price);
        $stmt_item->execute();
    }

    header("Location: quotations.php?success=1");
    exit;
} else {
    die("Gagal menyimpan penawaran: " . $conn->error);
}

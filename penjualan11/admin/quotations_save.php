<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari form
$customer_id  = $_POST['customer_id'];
$payment_term = $_POST['payment_term'];
$note         = $_POST['note'] ?? '';
$items        = json_decode($_POST['items'], true);

// Validasi data
if (!$customer_id || empty($items)) {
    die("Data tidak lengkap.");
}

// Ambil sales_id dari username login
$stmt_user = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt_user->bind_param("s", $_SESSION['username']);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc();
$sales_id = $user_data ? $user_data['id'] : 0;

// Generate nomor penawaran berdasarkan nomor terakhir
$result_last = $conn->query("SELECT number FROM quotations ORDER BY id DESC LIMIT 1");
$last_number = $result_last->fetch_assoc()['number'] ?? null;

if ($last_number) {
    $parts = explode('-', $last_number);
    $last_seq = intval(end($parts));
    $next_seq = $last_seq + 1;
} else {
    $next_seq = 1;
}

$number = 'Q-TSU-' . date('Ym') . '-' . str_pad($next_seq, 3, '0', STR_PAD_LEFT);

// Hitung total penawaran
$total = 0;
foreach ($items as $it) {
    $total += $it['total'];
}

// Simpan ke tabel quotations, termasuk note
$stmt_q = $conn->prepare("INSERT INTO quotations 
    (number, customer_id, sales_id, date, status, revision, payment_term, total, note) 
    VALUES (?, ?, ?, ?, 'Open', 0, ?, ?, ?)");
$stmt_q->bind_param("siissds", $number, $customer_id, $sales_id, date('Y-m-d'), $payment_term, $total, $note);

if ($stmt_q->execute()) {
    $quotation_id = $stmt_q->insert_id;

    // Simpan detail ke quotation_items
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

<?php
include '../config/koneksi.php';
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cek parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: invoices.php?msg=invalid_id");
    exit;
}

$id = intval($_GET['id']);

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // Hapus delivery_notes terkait dulu
    $stmt1 = mysqli_prepare($conn, "DELETE FROM delivery_notes WHERE invoice_id = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    // Hapus invoice
    $stmt2 = mysqli_prepare($conn, "DELETE FROM invoices WHERE id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);

    // Commit transaksi
    mysqli_commit($conn);

    header("Location: invoices.php?msg=deleted");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Error deleting invoice: " . $e->getMessage());
}

<?php
include '../config/koneksi.php';
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: quotations.php?msg=invalid_id");
    exit;
}

$id = intval($_GET['id']);

// --- Mulai transaksi ---
mysqli_begin_transaction($conn);

try {
    // Hapus dulu quotation_items
    $stmt1 = mysqli_prepare($conn, "DELETE FROM quotation_items WHERE quotation_id = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id);
    mysqli_stmt_execute($stmt1);

    // Hapus quotation utama
    $stmt2 = mysqli_prepare($conn, "DELETE FROM quotations WHERE id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);

    // Commit transaksi
    mysqli_commit($conn);

    header("Location: quotations.php?msg=deleted");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    header("Location: quotations.php?msg=error");
    exit;
}
?>

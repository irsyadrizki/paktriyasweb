<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID quotation
$id = intval($_GET['id']);
if (!$id) {
    die("ID quotation tidak valid.");
}

// Ambil data quotation dari database
$stmt = $conn->prepare("SELECT id, number, status FROM quotations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$quotation = $result->fetch_assoc();

if (!$quotation) {
    die("Quotation tidak ditemukan.");
}

// Proses update status jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'];
    $validStatuses = ['approved', 'gagal', 'open']; // ubah dari 'po' ke 'approved'
    if (!in_array($newStatus, $validStatuses)) {
        $error = "Status tidak valid.";
    } else {
        $updateStmt = $conn->prepare("UPDATE quotations SET status=? WHERE id=?");
        $updateStmt->bind_param("si", $newStatus, $id);
        if ($updateStmt->execute()) {
            header("Location: quotations.php");
            exit;
        } else {
            $error = "Gagal update status: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Status Quotation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Ubah Status Quotation</h2>
    <p>Quotation Number: <strong><?= htmlspecialchars($quotation['number']) ?></strong></p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="approved" <?= $quotation['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                <option value="gagal" <?= $quotation['status'] === 'gagal' ? 'selected' : '' ?>>Gagal</option>
                <option value="open" <?= $quotation['status'] === 'open' ? 'selected' : '' ?>>Open</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="quotations.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

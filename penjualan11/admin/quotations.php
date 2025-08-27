<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari tabel quotations dengan JOIN ke customers dan users (sales)
// sekaligus hitung total per quotation, tampilkan terbaru di atas
$query = "
SELECT q.*, 
       c.name AS customer_name, 
       u.username AS sales_username,
       (
         SELECT SUM((qi.price * qi.quantity) - ((qi.price * qi.quantity) * (qi.discount / 100)))
         FROM quotation_items qi
         WHERE qi.quotation_id = q.id
       ) AS total
FROM quotations q
LEFT JOIN customers c ON q.customer_id = c.id
LEFT JOIN users u ON q.sales_id = u.id
ORDER BY q.id DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotations</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR (versi Tailwind, sama seperti users.php) -->
<nav class="bg-gray-800 text-white px-6 py-3 overflow-x-auto">
    <ul class="flex space-x-6">
        <li><a href="dashboard.php" class="hover:underline">Dashboard</a></li>
        <li><a href="quotations.php" class="hover:underline font-semibold">Quotations</a></li>
        <li><a href="invoices.php" class="hover:underline">Invoices</a></li>
        <li><a href="delivery_notes.php" class="hover:underline">Delivery Notes</a></li>
        <li><a href="customers.php" class="hover:underline">Customers</a></li>
        <li><a href="products.php" class="hover:underline">Products</a></li>
        <li><a href="fixed_assets.php" class="hover:underline">Fixed Assets</a></li>
        <li><a href="consumable_stock.php" class="hover:underline">Consumable Stock</a></li>
        <li><a href="cashflow_categories.php" class="hover:underline">Cashflow Categories</a></li>
        <li><a href="cashflow.php" class="hover:underline">Cashflow</a></li>
        <li><a href="users.php" class="hover:underline">Users</a></li>
        <li><a href="logout.php" class="text-red-400 hover:underline" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
    </ul>
</nav>

<!-- CONTENT -->
<div class="p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Quotations</h2>
    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="quotations_add.php" class="btn btn-primary">Add Quotation</a>
            <a href="quotations_export.php" class="btn btn-success">Export Excel</a>
        </div>
    </div>

    <!-- Bungkus tabel dengan table-responsive biar bisa scroll di layar kecil -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover w-100">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Number</th>
                    <th>Customer Name</th>
                    <th>Sales Username</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['number']) ?></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><?= htmlspecialchars($row['sales_username']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>
                        <a href="quotations_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="quotations_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        <a href="quotations_preview.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Preview</a>
                        <a href="quotations_status.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">Ubah Status</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

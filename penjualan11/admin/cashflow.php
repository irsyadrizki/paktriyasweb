<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari tabel cashflow
$query = "SELECT * FROM cashflow";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cashflow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .navbar { overflow-x: auto; white-space: nowrap; }
        .navbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-gray-800 text-white px-6 py-3 navbar">
    <ul class="flex space-x-6">
        <li><a href="dashboard.php" class="hover:underline">Dashboard</a></li>
        <li><a href="quotations.php" class="hover:underline">Quotations</a></li>
        <li><a href="invoices.php" class="hover:underline">Invoices</a></li>
        <li><a href="delivery_notes.php" class="hover:underline">Delivery Notes</a></li>
        <li><a href="customers.php" class="hover:underline">Customers</a></li>
        <li><a href="products.php" class="hover:underline">Products</a></li>
        <li><a href="fixed_assets.php" class="hover:underline">Fixed Assets</a></li>
        <li><a href="consumable_stock.php" class="hover:underline">Consumable Stock</a></li>
        <li><a href="cashflow_categories.php" class="hover:underline">Cashflow Categories</a></li>
        <li><a href="cashflow.php" class="hover:underline font-semibold">Cashflow</a></li>
        <li><a href="users.php" class="hover:underline">Users</a></li>
        <li><a href="logout.php" class="text-red-400 hover:underline" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
    </ul>
</nav>

<!-- CONTENT -->
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Cashflow</h2>
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border text-center">ID</th>
                    <th class="px-4 py-2 border text-center">Tanggal</th>
                    <th class="px-4 py-2 border text-center">Jenis</th>
                    <th class="px-4 py-2 border text-center">Nominal</th>
                    <th class="px-4 py-2 border text-center">Kategori</th>
                    <th class="px-4 py-2 border text-center">Keterangan</th>
                    <th class="px-4 py-2 border text-center">Sumber Dana</th>
                    <th class="px-4 py-2 border text-center">Invoice ID</th>
                    <th class="px-4 py-2 border text-center">Status</th>
                    <th class="px-4 py-2 border text-center">Created By</th>
                    <th class="px-4 py-2 border text-center">Jatuh Tempo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center"><?= $row['id'] ?></td>
                    <td class="px-4 py-2 border text-center"><?= htmlspecialchars($row['tanggal']) ?></td>
                    <td class="px-4 py-2 border text-center">
                        <?php if (strtolower($row['jenis']) === 'income'): ?>
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded">Income</span>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded">Expense</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 border text-right"><?= number_format($row['nominal'], 2) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['kategori']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['sumber_dana']) ?></td>
                    <td class="px-4 py-2 border text-center"><?= $row['invoice_id'] ?></td>
                    <td class="px-4 py-2 border text-center">
                        <?php
                            $status = strtolower($row['status']);
                            if ($status === 'paid') {
                                echo '<span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded">Paid</span>';
                            } elseif ($status === 'unpaid') {
                                echo '<span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded">Unpaid</span>';
                            } elseif ($status === 'overdue') {
                                echo '<span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded">Overdue</span>';
                            } else {
                                echo htmlspecialchars($row["status"]);
                            }
                        ?>
                    </td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['created_by']) ?></td>
                    <td class="px-4 py-2 border text-center"><?= htmlspecialchars($row['jatuh_tempo']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

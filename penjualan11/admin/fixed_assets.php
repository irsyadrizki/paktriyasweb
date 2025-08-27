<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari tabel fixed_assets
$query = "SELECT * FROM fixed_assets";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fixed Assets</title>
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
        <li><a href="fixed_assets.php" class="hover:underline font-semibold">Fixed Assets</a></li>
        <li><a href="consumable_stock.php" class="hover:underline">Consumable Stock</a></li>
        <li><a href="cashflow_categories.php" class="hover:underline">Cashflow Categories</a></li>
        <li><a href="cashflow.php" class="hover:underline">Cashflow</a></li>
        <li><a href="users.php" class="hover:underline">Users</a></li>
        <li><a href="logout.php" class="text-red-400 hover:underline" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
    </ul>
</nav>

<!-- CONTENT -->
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Fixed Assets</h2>
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Asset Name</th>
                    <th class="px-4 py-2 border">Quantity</th>
                    <th class="px-4 py-2 border">Value per Item</th>
                    <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">Created By</th>
                    <th class="px-4 py-2 border">Created Date</th>
                    <th class="px-4 py-2 border">Last Updated</th>
                    <th class="px-4 py-2 border">Purchase Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center"><?= $row['id'] ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['asset_name']) ?></td>
                    <td class="px-4 py-2 border text-center"><?= $row['quantity'] ?></td>
                    <td class="px-4 py-2 border text-right">Rp <?= number_format($row['value_per_item'], 0, ',', '.') ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['description']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['created_by']) ?></td>
                    <td class="px-4 py-2 border text-center"><?= $row['created_date'] ?></td>
                    <td class="px-4 py-2 border text-center"><?= $row['last_updated'] ?></td>
                    <td class="px-4 py-2 border text-center"><?= $row['purchase_date'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

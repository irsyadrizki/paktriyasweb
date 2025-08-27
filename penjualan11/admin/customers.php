<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari tabel customers
$query = "SELECT * FROM customers";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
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
        <li><a href="customers.php" class="hover:underline font-semibold">Customers</a></li>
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
    <h2 class="text-2xl font-bold mb-4">Customers</h2>
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Address</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">PIC Name</th>
                    <th class="px-4 py-2 border">PIC Phone</th>
                    <th class="px-4 py-2 border">PIC Email</th>
                    <th class="px-4 py-2 border">Created By</th>
                    <th class="px-4 py-2 border">NPWP</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center"><?= $row['id'] ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['address']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['phone']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['pic_name']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['pic_phone']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['pic_email']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['created_by']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['npwp']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari tabel users
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-gray-800 text-white px-6 py-3">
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
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Users</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 text-left">ID</th>
                    <th class="py-2 px-4 text-left">Username</th>
                    <th class="py-2 px-4 text-left">Role</th>
                    <th class="py-2 px-4 text-left">Full Name</th>
                    <th class="py-2 px-4 text-left">Phone</th>
                    <th class="py-2 px-4 text-left">Email</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 px-4"><?= $row['id'] ?></td>
                        <td class="py-2 px-4"><?= $row['username'] ?></td>
                        <td class="py-2 px-4"><?= $row['role'] ?></td>
                        <td class="py-2 px-4"><?= $row['fullname'] ?></td>
                        <td class="py-2 px-4"><?= $row['phone'] ?></td>
                        <td class="py-2 px-4"><?= $row['email'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

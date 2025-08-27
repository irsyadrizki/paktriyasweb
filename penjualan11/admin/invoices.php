<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data invoices beserta info quotation dan customer
$query = "
    SELECT i.*, q.number AS quotation_number, c.name AS customer_name
    FROM invoices i
    LEFT JOIN quotations q ON i.quotation_id = q.id
    LEFT JOIN customers c ON q.customer_id = c.id
    ORDER BY i.date DESC, i.id DESC
";
$result = mysqli_query($conn, $query);
if (!$result) die('Error: ' . mysqli_error($conn));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoices</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.navbar{overflow-x:auto;white-space:nowrap}.navbar::-webkit-scrollbar{display:none}</style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR (sama seperti dashboard) -->
<nav class="bg-gray-800 text-white px-6 py-3 navbar">
    <ul class="flex space-x-6">
        <li><a href="dashboard.php" class="hover:underline">Dashboard</a></li>
        <li><a href="quotations.php" class="hover:underline">Quotations</a></li>
        <li><a href="invoices.php" class="hover:underline font-semibold">Invoices</a></li>
        <li><a href="delivery_notes.php" class="hover:underline">Delivery Notes</a></li>
        <li><a href="customers.php" class="hover:underline">Customers</a></li>
        <li><a href="products.php" class="hover:underline">Products</a></li>
        <li><a href="fixed_assets.php" class="hover:underline">Fixed Assets</a></li>
        <li><a href="consumable_stock.php" class="hover:underline">Consumable Stock</a></li>
        <li><a href="cashflow.php" class="hover:underline">Cashflow</a></li>
        <li><a href="users.php" class="hover:underline">Users</a></li>
        <li><a href="logout.php" class="text-red-400 hover:underline" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
    </ul>
</nav>

<!-- CONTENT -->
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Invoices</h2>
        <a href="invoices_add.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Add Invoice</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Invoice Number</th>
                    <th class="px-4 py-2 border">Quotation</th>
                    <th class="px-4 py-2 border">Customer</th>
                    <th class="px-4 py-2 border">Date</th>
                    <th class="px-4 py-2 border">Due Date</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Payment Terms</th>
                    <th class="px-4 py-2 border">PO Number</th>
                    <th class="px-4 py-2 border">Notes</th>
                    <th class="px-4 py-2 border">Total</th>
                    <th class="px-4 py-2 border">Non VAT</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center"><?= $row['id'] ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['number']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['quotation_number']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td class="px-4 py-2 border"><?= date('d M Y', strtotime($row['date'])) ?></td>
                    <td class="px-4 py-2 border"><?= date('d M Y', strtotime($row['due_date'])) ?></td>
                    <td class="px-4 py-2 border">
                        <?php if($row['status']=='Paid'): ?>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm"><?= $row['status'] ?></span>
                        <?php else: ?>
                            <span class="bg-yellow-400 text-black px-2 py-1 rounded text-sm"><?= $row['status'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['payment_terms']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['po_number']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['notes']) ?></td>
                    <td class="px-4 py-2 border text-right">Rp <?= number_format($row['total'],0,',','.') ?></td>
                    <td class="px-4 py-2 border text-center">
                        <?php if($row['non_vat']): ?>
                            <span class="bg-blue-500 text-white px-2 py-1 rounded text-sm">Yes</span>
                        <?php else: ?>
                            No
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 border text-center">
                        <a href="invoices_delete.php?id=<?= $row['id'] ?>"
                           class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                           onclick="return confirm('Are you sure you want to delete this invoice?');">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

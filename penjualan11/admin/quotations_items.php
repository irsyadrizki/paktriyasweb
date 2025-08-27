<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data dari quotation_items
$query = "
    SELECT 
        id,
        quotation_id,
        product_id,
        quantity,
        price,
        discount,
        kan_price
    FROM 
        quotation_items
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quotation Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR ATAS -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="quotations_items.php">Quotation Items</a></li>
                <li class="nav-item"><a class="nav-link" href="quotations.php">Quotations</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="invoices.php">Invoices</a></li>
                <li class="nav-item"><a class="nav-link" href="fixed_assets.php">Fixed Assets</a></li>
                <li class="nav-item"><a class="nav-link" href="delivery_notes.php">Delivery Notes</a></li>
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="consumable_stock.php">Consumable Stock</a></li>
                <li class="nav-item"><a class="nav-link" href="cashflow_categories.php">Cashflow Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="cashflow.php">Cashflow</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>


<!-- CONTENT -->
<div class="container mt-4">
    <h2>Quotation Items</h2>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Quotation ID</th>
                <th>Product ID</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Discount</th>
                <th>KAN Price</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['quotation_id'] ?></td>
                    <td><?= $row['product_id'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td><?= number_format($row['discount'], 2) ?></td>
                    <td><?= $row['kan_price'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// set header supaya browser download file excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=quotations_export.xls");
header("Pragma: no-cache");
header("Expires: 0");

// ambil data quotations
$query = "
SELECT q.id, q.number, c.name AS customer_name, u.username AS sales_username, q.status
FROM quotations q
LEFT JOIN customers c ON q.customer_id = c.id
LEFT JOIN users u ON q.sales_id = u.id
ORDER BY q.id DESC
";
$result = mysqli_query($conn, $query);

// buat tabel excel
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Number</th>
        <th>Customer Name</th>
        <th>Sales Username</th>
        <th>Status</th>
        <th>Total</th>
        <th>Products</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    // ambil produk untuk quotation ini dari tabel products
    $items_query = "
    SELECT p.name AS product_name, qi.price, qi.quantity, qi.discount
    FROM quotation_items qi
    LEFT JOIN products p ON qi.product_id = p.id
    WHERE qi.quotation_id = {$row['id']}
    ";
    $items_result = mysqli_query($conn, $items_query);
    
    $products = [];
    $total_quotation = 0;
    while ($item = mysqli_fetch_assoc($items_result)) {
        $total_item = ($item['price'] * $item['quantity']) - (($item['price'] * $item['quantity']) * ($item['discount'] / 100));
        $total_quotation += $total_item;
        $products[] = $item['product_name']; // hanya nama produk
    }
    $products_text = implode(", ", $products);
    
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['number']}</td>
            <td>{$row['customer_name']}</td>
            <td>{$row['sales_username']}</td>
            <td>{$row['status']}</td>
            <td>{$total_quotation}</td>
            <td>{$products_text}</td>
          </tr>";
}
echo "</table>";
exit;
?>

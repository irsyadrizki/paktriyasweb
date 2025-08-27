<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id']);
if (!$id) die("ID penawaran tidak valid.");

// Ambil data quotation
$stmt = $conn->prepare("SELECT * FROM quotations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$quotation = $stmt->get_result()->fetch_assoc();
if (!$quotation) die("Penawaran tidak ditemukan.");

// Ambil data customer dan produk
$customers = mysqli_query($conn, "SELECT id, name FROM customers ORDER BY name");
$products  = mysqli_query($conn, "SELECT * FROM products ORDER BY name");

// Ambil items quotation
$stmt_items = $conn->prepare("SELECT qi.*, p.code, p.name AS product_name FROM quotation_items qi
                              JOIN products p ON p.id = qi.product_id
                              WHERE quotation_id = ?");
$stmt_items->bind_param("i", $id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$items_data = [];
while ($row = $result_items->fetch_assoc()) {
    $items_data[] = [
        'product_id' => $row['product_id'],
        'produk'     => $row['code'] . ' - ' . $row['product_name'],
        'qty'        => $row['quantity'],
        'harga'      => $row['price'],
        'disc'       => $row['discount'],
        'total'      => ($row['price'] * $row['quantity']) - (($row['price'] * $row['quantity']) * ($row['discount']/100)),
        'kan_price'  => $row['kan_price']
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penawaran #<?= htmlspecialchars($quotation['number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body class="p-4">

<h3>Edit Penawaran #<?= htmlspecialchars($quotation['number']) ?></h3>

<form action="quotations_update.php" method="post">
    <input type="hidden" name="id" value="<?= $quotation['id'] ?>">

    <div class="mb-3 row">
        <div class="col-md-6">
            <label>Customer</label>
            <div class="input-group">
                <select name="customer_id" id="customer" class="form-select" required>
                    <option value="">- Pilih Customer -</option>
                    <?php
                    mysqli_data_seek($customers, 0);
                    while ($c = mysqli_fetch_assoc($customers)): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $quotation['customer_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal" title="Tambah Customer Baru">+</button>
            </div>
        </div>
        <div class="col-md-6">
            <label>Payment Term</label>
            <input type="text" name="payment_term" class="form-control" value="<?= htmlspecialchars($quotation['payment_term']) ?>" required>
        </div>
    </div>

    <h5>Item Penawaran</h5>
    <div class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label>Produk</label>
            <select id="product" class="form-select">
                <option value="">- Pilih Produk -</option>
                <?php
                mysqli_data_seek($products, 0);
                while ($p = mysqli_fetch_assoc($products)): ?>
                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>">
                        <?= $p['code'] ?> - <?= htmlspecialchars($p['name']) ?> - Rp <?= number_format($p['price'],0,',','.') ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-1">
            <label>Qty</label>
            <input type="number" id="qty" class="form-control" value="1" min="1">
        </div>
        <div class="col-md-1">
            <label>Disc (%)</label>
            <input type="number" id="disc" class="form-control" value="0" min="0" max="100">
        </div>
        <div class="col-md-4">
            <label>Sertifikat KAN</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="kan" value="0" checked> None
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="kan" value="600000"> 600k
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="kan" value="1500000"> 1.5M
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="kan" value="3000000"> 3M
            </div>
        </div>
        <div class="col-md-2">
            <button type="button" id="addItem" class="btn btn-primary w-100">Add</button>
        </div>
    </div>

    <table class="table table-bordered" id="quotationTable">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Disc</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <input type="hidden" name="items" id="itemsData">

    <div class="mb-3">
        <label for="note" class="form-label">Catatan / Note</label>
        <textarea name="note" id="note" class="form-control" rows="3"><?= htmlspecialchars($quotation['note']) ?></textarea>
    </div>

    <div class="d-flex gap-2">
        <a href="quotations.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Update Penawaran</button>
    </div>
</form>

<!-- Modal Tambah Customer sama seperti add -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAddCustomer">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCustomerModalLabel">Tambah Customer Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- form fields sama seperti add -->
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Customer</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#customer').select2({ placeholder: "Cari Customer...", allowClear: true });
    $('#product').select2({ placeholder: "Cari Produk...", allowClear: true });

    // Load items dari database
    let items = <?= json_encode($items_data) ?>;
    renderTable();

    $("#addItem").click(function() {
        let productId = $("#product").val();
        let productText = $("#product option:selected").text();
        let price = parseInt($("#product option:selected").data("price")) || 0;
        let qty = parseInt($("#qty").val()) || 1;
        let disc = parseFloat($("#disc").val()) || 0;
        let kan = parseInt($("input[name='kan']:checked").val()) || 0;

        if (!productId) { alert("Pilih produk terlebih dahulu!"); return; }

        let hargaDenganKAN = price + kan;
        let total = (hargaDenganKAN * qty) - ((hargaDenganKAN * qty) * (disc / 100));

        let produkLabel = productText;
        if (kan > 0) {
            produkLabel += ` (Include KAN Certificate Rp ${kan.toLocaleString('id-ID')})`;
        }

        let existingIndex = items.findIndex(i => i.product_id == productId && i.kan_price == kan && i.disc == disc);
        if (existingIndex >= 0) {
            items[existingIndex].qty += qty;
            items[existingIndex].total = (items[existingIndex].harga * items[existingIndex].qty) - ((items[existingIndex].harga * items[existingIndex].qty) * (disc / 100));
        } else {
            items.push({
                product_id: productId,
                produk: produkLabel,
                qty: qty,
                harga: hargaDenganKAN,
                disc: disc,
                total: total,
                kan_price: kan
            });
        }

        renderTable();
    });

    function renderTable() {
        let tbody = $("#quotationTable tbody");
        tbody.empty();
        items.forEach((item, index) => {
            tbody.append(`
                <tr>
                    <td>${item.produk}</td>
                    <td>${item.qty}</td>
                    <td>${item.harga.toLocaleString('id-ID')}</td>
                    <td>${item.disc}%</td>
                    <td>${item.total.toLocaleString('id-ID')}</td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${index})">X</button></td>
                </tr>
            `);
        });
        $("#itemsData").val(JSON.stringify(items));
    }

    window.removeItem = function(index) {
        items.splice(index, 1);
        renderTable();
    }

    $("#formAddCustomer").submit(function(e) {
        e.preventDefault();
        let form = $(this);
        let modal = $("#addCustomerModal");

        $.ajax({
            url: 'customers_add_process.php',
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let newOption = new Option(response.customer.name, response.customer.id, false, true);
                    $('#customer').append(newOption).trigger('change');
                    modal.modal('hide');
                    form[0].reset();
                } else {
                    alert('Gagal tambah customer: ' + response.message);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan data customer.');
            }
        });
    });
});
</script>

</body>
</html>

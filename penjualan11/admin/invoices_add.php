<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil list quotations Approved dan belum fully invoiced
$quotations = mysqli_query($conn, "
    SELECT q.id, q.number, c.name AS customer_name, q.total, 
           IFNULL((SELECT SUM(total) FROM invoices WHERE quotation_id=q.id), 0) as total_invoiced
    FROM quotations q
    JOIN customers c ON q.customer_id = c.id
    WHERE q.status='Approved'
    HAVING (q.total - total_invoiced) > 0
    ORDER BY q.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .info-box { background:#f8f9fa; padding:15px; border:1px solid #ddd; border-radius:6px; }
        .info-label { font-weight:bold; }
    </style>
    <script>
        function togglePartial() {
            const checkbox = document.getElementById("is_partial");
            const fields = document.getElementById("partial-fields");
            fields.style.display = checkbox.checked ? "flex" : "none";
        }

        function showQuotationInfo() {
            const select = document.getElementById('quotation_id');
            const infoBox = document.getElementById('q-info');
            const option = select.selectedOptions[0];
            if (!option.value) {
                infoBox.innerHTML = '<p class="text-muted">Info quotation akan muncul setelah dipilih.</p>';
                return;
            }
            const number = option.dataset.number;
            const customer = option.dataset.customer;
            const total = parseFloat(option.dataset.total);
            const invoiced = parseFloat(option.dataset.invoiced);
            const remaining = total - invoiced;
            infoBox.innerHTML = `
                <p><span class="info-label">Quotation Number:</span> ${number}</p>
                <p><span class="info-label">Customer:</span> ${customer}</p>
                <p><span class="info-label">Total:</span> Rp ${total.toLocaleString()}</p>
                <p><span class="info-label">Sudah Ditagih:</span> Rp ${invoiced.toLocaleString()}</p>
                <p><span class="info-label">Sisa Tagihan:</span> Rp ${remaining.toLocaleString()}</p>
            `;
        }

        function validateForm() {
            const checkbox = document.getElementById("is_partial");
            if (checkbox.checked) {
                const percentage = document.querySelector('input[name="percentage"]').value;
                const nominal = document.querySelector('input[name="nominal"]').value;
                if (!percentage && !nominal) {
                    alert("Masukkan Persentase atau Nominal untuk tagihan sebagian!");
                    return false;
                }
            }
            return true;
        }
    </script>
</head>
<body>
<div class="container mt-4">
    <h2>New Invoice</h2>
    <form action="invoices_save.php" method="post" onsubmit="return validateForm()">

        <!-- PILIH QUOTATION -->
        <div class="mb-3">
            <label class="form-label">Pilih Quotation:</label>
            <select name="quotation_id" id="quotation_id" class="form-select" onchange="showQuotationInfo()" required>
                <option value="">-- Pilih Quotation --</option>
                <?php while($q = mysqli_fetch_assoc($quotations)): ?>
                    <?php $remaining = $q['total'] - $q['total_invoiced']; ?>
                    <option value="<?= $q['id'] ?>" 
                        data-number="<?= htmlspecialchars($q['number']) ?>" 
                        data-customer="<?= htmlspecialchars($q['customer_name']) ?>" 
                        data-total="<?= $q['total'] ?>" 
                        data-invoiced="<?= $q['total_invoiced'] ?>">
                        <?= htmlspecialchars($q['number']) ?> - <?= htmlspecialchars($q['customer_name']) ?> (Sisa: Rp <?= number_format($remaining,0,',','.') ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- INFO QUOTATION -->
        <div id="q-info" class="info-box mb-3">
            <p class="text-muted">Info quotation akan muncul setelah dipilih.</p>
        </div>

        <!-- OPSI PENAGIHAN -->
        <div class="mb-3">
            <label class="form-label">Opsi Penagihan:</label><br>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="is_partial" id="is_partial" value="1" onchange="togglePartial()">
                <label class="form-check-label" for="is_partial">Tagih Sebagian (DP/Termin)</label>
            </div>
            <div class="row mt-2" id="partial-fields" style="display:none;">
                <div class="col-md-6 mb-2">
                    <input type="number" name="percentage" class="form-control" placeholder="Persentase (%)" min="1" max="100">
                </div>
                <div class="col-md-6 mb-2">
                    <input type="number" name="nominal" class="form-control" placeholder="Atau Nominal Langsung" min="0">
                </div>
            </div>
        </div>

        <!-- DETAIL INVOICE -->
        <div class="mb-3">
            <label class="form-label">Payment Terms</label>
            <input type="text" name="payment_terms" class="form-control" value="30 days">
        </div>
        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">PO Number</label>
            <input type="text" name="po_number" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="non_vat" value="1" class="form-check-input" id="non_vat">
            <label class="form-check-label" for="non_vat">Non PPN</label>
        </div>

        <button type="submit" class="btn btn-success">Save Invoice</button>
        <a href="invoices.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

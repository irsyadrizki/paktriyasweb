<?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

// --- Filter Tahun & Bulan ---
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : 'all';

// --- Statistik Penawaran ---
$whereDate = "YEAR(date)='$selectedYear'";
if ($selectedMonth != 'all') $whereDate .= " AND MONTH(date)='$selectedMonth'";

// Total
$queryTotal   = "SELECT COUNT(*) as total, SUM(total) as total_value FROM quotations WHERE $whereDate";
$queryApproved = "SELECT COUNT(*) as total, SUM(total) as total_value FROM quotations WHERE $whereDate AND TRIM(UPPER(status))='APPROVED'";
$queryClosed   = "SELECT COUNT(*) as total, SUM(total) as total_value FROM quotations WHERE $whereDate AND TRIM(UPPER(status))='CLOSED'";
$queryOpen     = "SELECT COUNT(*) as total, SUM(total) as total_value FROM quotations WHERE $whereDate AND TRIM(UPPER(status))='OPEN'";

$dataTotal    = mysqli_fetch_assoc(mysqli_query($conn, $queryTotal));
$dataApproved = mysqli_fetch_assoc(mysqli_query($conn, $queryApproved));
$dataClosed   = mysqli_fetch_assoc(mysqli_query($conn, $queryClosed));
$dataOpen     = mysqli_fetch_assoc(mysqli_query($conn, $queryOpen));

$totalQuotations   = $dataTotal['total'] ?: 1;
$approvedPercentage = round(($dataApproved['total'] / $totalQuotations) * 100, 2);
$closedPercentage   = round(($dataClosed['total'] / $totalQuotations) * 100, 2);
$openPercentage     = round(($dataOpen['total'] / $totalQuotations) * 100, 2);

// --- Total Invoice ---
$whereInvoiceDate = "YEAR(date)='$selectedYear'";
$queryTotalInvoice = "SELECT SUM(total) as total_invoice FROM invoices WHERE $whereInvoiceDate";
$totalInvoiceData = mysqli_fetch_assoc(mysqli_query($conn, $queryTotalInvoice));
$totalInvoice = $totalInvoiceData['total_invoice'] ?? 0;

// --- Invoice Jatuh Tempo < 7 Hari ---
$today = date('Y-m-d');
$sevenDaysLater = date('Y-m-d', strtotime('+7 days'));

$queryDueTotal = "SELECT SUM(total) AS total_due 
                  FROM invoices 
                  WHERE due_date BETWEEN '$today' AND '$sevenDaysLater' 
                  AND TRIM(UPPER(status))='BELUM BAYAR'";
$dueTotalData = mysqli_fetch_assoc(mysqli_query($conn, $queryDueTotal));
$totalDue = $dueTotalData['total_due'] ?? 0;

$queryDueList = "SELECT * FROM invoices 
                 WHERE due_date BETWEEN '$today' AND '$sevenDaysLater' 
                 AND TRIM(UPPER(status))='BELUM BAYAR'
                 ORDER BY due_date ASC";
$dueList = mysqli_query($conn, $queryDueList);

// --- Bulan ---
$months = [
    '01' => 'Januari','02' => 'Februari','03' => 'Maret',
    '04' => 'April','05' => 'Mei','06' => 'Juni',
    '07' => 'Juli','08' => 'Agustus','09' => 'September',
    '10' => 'Oktober','11' => 'November','12' => 'Desember'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>.navbar{overflow-x:auto;white-space:nowrap}.navbar::-webkit-scrollbar{display:none}</style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-gray-800 text-white px-6 py-3 navbar">
    <ul class="flex space-x-6">
        <li><a href="dashboard.php" class="hover:underline font-semibold">Dashboard</a></li>
        
        <li><a href="quotations.php?year=<?= $selectedYear ?>&month=<?= $selectedMonth ?>" class="hover:underline">Quotations</a></li>
        <li><a href="invoices.php" class="hover:underline">Invoices</a></li>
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

<div class="p-6">
    <!-- Header & Filter -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Selamat datang, <?= $_SESSION['fullname']; ?> (Admin)</h1>
        <form method="get" class="mt-4 flex items-center">
            <span class="mr-2">Tahun:</span>
            <select name="year" class="border rounded px-3 py-1">
                <?php for($year=2020;$year<=2030;$year++): ?>
                    <option value="<?= $year ?>" <?= $year==$selectedYear?'selected':'' ?>><?= $year ?></option>
                <?php endfor; ?>
            </select>
            <span class="mx-2">Bulan:</span>
            <select name="month" class="border rounded px-3 py-1">
                <option value="all" <?= $selectedMonth=='all'?'selected':'' ?>>Semua Bulan</option>
                <?php foreach($months as $num=>$name): ?>
                    <option value="<?= $num ?>" <?= $num==$selectedMonth?'selected':'' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="ml-2 bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Filter</button>
        </form>
    </div>

    <!-- Statistik Penawaran -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">STATISTIK PENAWARAN (<?= $selectedMonth=='all'?'Semua Bulan':$months[$selectedMonth] ?> <?= $selectedYear ?>)</h2>
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="border-r pr-4">
                <p class="text-gray-600">Total</p>
                <p class="text-2xl font-bold"><?= $dataTotal['total'] ?? 0 ?></p>
                <p class="text-gray-600">Rp <?= number_format($dataTotal['total_value'] ?? 0,2) ?></p>
            </div>
            <div class="border-r pr-4">
                <p class="text-gray-600">Approved</p>
                <p class="text-2xl font-bold"><?= $dataApproved['total'] ?? 0 ?></p>
                <p class="text-gray-600">Rp <?= number_format($dataApproved['total_value'] ?? 0,2) ?></p>
            </div>
            <div class="border-r pr-4">
                <p class="text-gray-600">Closed</p>
                <p class="text-2xl font-bold"><?= $dataClosed['total'] ?? 0 ?></p>
                <p class="text-gray-600">Rp <?= number_format($dataClosed['total_value'] ?? 0,2) ?></p>
            </div>
            <div>
                <p class="text-gray-600">Open</p>
                <p class="text-2xl font-bold"><?= $dataOpen['total'] ?? 0 ?></p>
                <p class="text-gray-600">Rp <?= number_format($dataOpen['total_value'] ?? 0,2) ?></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold mb-2">PERSENTASE PENAWARAN</h3>
                <div class="h-64"><canvas id="offerChart"></canvas></div>
            </div>
            <div>
                <h3 class="font-semibold mb-2">NILAI PENAWARAN (Rp)</h3>
                <div class="h-64"><canvas id="valueChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Invoice Section -->
    <div class="grid grid-cols-2 gap-6 mb-6">
        <!-- Invoice Jatuh Tempo < 7 Hari -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">INVOICE JATUH TEMPO < 7 HARI</h2>
            <div class="border rounded p-4 mb-4">
                <p class="text-gray-600">Total Semua Belum Bayar</p>
                <p class="text-2xl font-bold">Rp <?= number_format($totalDue,2) ?></p>
                <p class="text-gray-600">Invoice jatuh tempo <?= date('d M Y', strtotime($today)) ?> s/d <?= date('d M Y', strtotime($sevenDaysLater)) ?></p>
            </div>
            <?php if(mysqli_num_rows($dueList) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Nomor Invoice</th>
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">Jatuh Tempo</th>
                                <th class="px-4 py-2 border">Total (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; while($row=mysqli_fetch_assoc($dueList)): ?>
                            <tr>
                                <td class="px-4 py-2 border text-center"><?= $i++ ?></td>
                                <td class="px-4 py-2 border"><?= $row['number'] ?></td>
                                <td class="px-4 py-2 border"><?= $row['date'] ?></td>
                                <td class="px-4 py-2 border"><?= $row['due_date'] ?></td>
                                <td class="px-4 py-2 border text-right"><?= number_format($row['total'],2) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-gray-600">Tidak ada invoice jatuh tempo dalam 7 hari ke depan.</p>
            <?php endif; ?>
        </div>

        <!-- Total Invoice -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">TOTAL INVOICE</h2>
            <div class="border rounded p-4">
                <p class="text-2xl font-bold mb-2">Rp <?= number_format($totalInvoice,2) ?></p>
                <p class="text-gray-600">Filter: <?= $selectedYear ?></p>
            </div>
        </div>
    </div>
</div>

<script>
    // Pie Chart
    new Chart(document.getElementById('offerChart').getContext('2d'), {
        type:'pie',
        data:{
            labels:[
                'Approved (<?= $approvedPercentage ?>%)',
                'Closed (<?= $closedPercentage ?>%)',
                'Open (<?= $openPercentage ?>%)'
            ],
            datasets:[{
                data:[<?= $approvedPercentage ?>,<?= $closedPercentage ?>,<?= $openPercentage ?>],
                backgroundColor:['#3b82f6','#ef4444','#10b981'],
                borderWidth:1
            }]
        },
        options:{ responsive:true, maintainAspectRatio:false }
    });

    // Bar Chart
    new Chart(document.getElementById('valueChart').getContext('2d'),{
        type:'bar',
        data:{
            labels:['Open','Approved','Closed'],
            datasets:[{
                label:'Total Nilai per Status',
                data:[
                    <?= $dataOpen['total_value'] ?? 0 ?>,
                    <?= $dataApproved['total_value'] ?? 0 ?>,
                    <?= $dataClosed['total_value'] ?? 0 ?>
                ],
                backgroundColor:['#10b981','#3b82f6','#ef4444'],
                borderWidth:1
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            scales:{ y:{ beginAtZero:true, ticks:{ callback:function(v){return 'Rp '+(v/1000000).toLocaleString()+' jt';} } } },
            plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label:function(c){return 'Rp '+c.raw.toLocaleString();} } } }
        }
    });
</script>
</body>
</html>

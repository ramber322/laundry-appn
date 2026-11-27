<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Logs</title>
    <link rel="stylesheet" href="<?= base_url('css/admin_global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/payment_logs.css') ?>">
</head>
<body>

<!-- Mobile hamburger + overlay -->
<button type="button" class="hamburger" id="hamburgerBtn" aria-label="Toggle menu">
    <span></span>
    <span></span>
    <span></span>
</button>


<div class="admin-layout">
   <aside class="sidebar">
    <?= $this->include('partials/admin_sidebar') ?>
  </aside>

    <div class="main-content">
        <header class="topbar">
            <h2 style="font-size: 1.25rem; color: var(--text);">Payment Logs</h2>
            <button class="btn-export" onclick="exportPaymentsCsv()">
                <img src="<?= base_url('images/download-icon-order.svg') ?>" alt="" class="download-icon">
                Export CSV
            </button>
        </header>

        <div class="content-area">

            <!-- SUMMARY CARDS -->
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-label">Total Collected</div>
                    <div class="summary-value green">₱<?= number_format($totalCollected, 2) ?></div>
                    <div class="summary-sub"><?= $totalTransactions ?> payments received</div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Total Transactions</div>
                    <div class="summary-value blue"><?= $totalTransactions ?></div>
                    <div class="summary-sub">Completed orders</div>
                </div>
                <div class="summary-card">
                    <div class="summary-label">Average Payment</div>
                    <div class="summary-value">₱<?= number_format($avgPayment, 2) ?></div>
                    <div class="summary-sub">Per transaction</div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="toolbar">
                <div class="filters">
                    <select class="filter-select" id="filter-range">
                        <option value="all" selected>All Time</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                    </select>
                    <select class="filter-select" id="filter-service">
                        <option value="">All Services</option>
                        <option value="Wash & Fold">Wash & Fold</option>
                        <option value="Wash & Dry">Wash & Dry</option>
                    </select>
                </div>
                <input type="text" class="search-input" id="search-input" placeholder="Search code, name, or phone...">
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">#</th>
                            <th>Claim Code</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Weight</th>
                            <th>Amount Paid</th>
                            <th>Paid On</th>
                        </tr>
                    </thead>
                    <tbody id="payment-body">
                        <?php if (empty($payments)): ?>
                            <tr><td colspan="7" class="empty-state">No payments recorded yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($payments as $index => $p): ?>
                                <tr class="payment-row" 
                                    data-date="<?= date('Y-m-d', strtotime($p['completed_at'])) ?>"
                                    data-service="<?= esc($p['service']) ?>"
                                    data-name="<?= esc($p['name']) ?>"
                                    data-code="<?= esc($p['claim_code']) ?>"
                                    data-phone="<?= esc($p['phone']) ?>"
                                    data-price="<?= esc($p['price']) ?>"
                                    data-weight="<?= esc($p['weight']) ?>"
                                    data-time="<?= date('g:i A', strtotime($p['completed_at'])) ?>"
                                >
                                    <td style="text-align: center; color: var(--text-muted); font-weight: 600;"><?= $index + 1 ?></td>
                                    <td><span class="claim-code"><?= esc($p['claim_code']) ?></span></td>
                                    <td>
                                        <div class="cust-info">
                                            <span class="cust-name"><?= esc($p['name']) ?></span>
                                            <span class="cust-phone"><?= esc($p['phone']) ?></span>
                                        </div>
                                    </td>
                                    <td style="font-size: 0.85rem; font-weight: 600; color: <?= $p['service'] === 'Wash & Dry' ? '#d97706' : '#2563eb' ?>;">
                                        <?= esc($p['service']) ?>
                                    </td>
                                    <td style="font-size: 0.85rem; color: var(--text-muted);"><?= esc($p['weight']) ?> kg</td>
                                    <td><span class="amount">₱<?= number_format($p['price'], 2) ?></span></td>
                                    <td>
                                        <div class="date-cell">
                                            <strong><?= date('M j, Y', strtotime($p['completed_at'])) ?></strong>
                                            <?= date('g:i A', strtotime($p['completed_at'])) ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    // =========================================
    // EXPORT CSV (respects active filters)
    // =========================================
    function exportPaymentsCsv() {
        // Only export rows that are currently visible after filters
        const rows = Array.from(document.querySelectorAll('.payment-row'))
            .filter(row => row.style.display !== 'none');

        if (rows.length === 0) {
            alert('No payments to export with the current filters.');
            return;
        }

        const csvData = [
            ['Claim Code', 'Customer', 'Phone', 'Service', 'Weight (kg)', 'Amount Paid (PHP)', 'Date', 'Time']
        ];

        rows.forEach(row => {
            // Convert "2026-11-01" -> "Nov 1, 2026" so Excel doesn't auto-convert to #####
            const d = new Date(row.dataset.date + 'T00:00:00');
            const niceDate = d.toLocaleDateString('en-US', {
                month: 'short', day: 'numeric', year: 'numeric'
            });

            csvData.push([
                row.dataset.code,
                row.dataset.name,
                row.dataset.phone,
                row.dataset.service,
                row.dataset.weight,
                parseFloat(row.dataset.price).toFixed(2),
                niceDate,
                row.dataset.time,
            ]);
        });

        // Build CSV with proper escaping (handles commas/quotes in names)
        const csv = csvData
            .map(r => r.map(c => `"${String(c ?? '').replace(/"/g, '""')}"`).join(','))
            .join('\r\n');

        // \uFEFF = UTF-8 BOM so Excel reads ₱ and accents correctly
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `payment-logs-${new Date().toISOString().slice(0, 10)}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    // =========================================
    // LIVE FILTERING (Date, Service, Search)
    // =========================================
    function filterPayments() {
        const searchTerm = document.getElementById("search-input").value.toLowerCase().trim();
        const serviceFilter = document.getElementById("filter-service").value;
        const rangeFilter = document.getElementById("filter-range").value;

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);

        document.querySelectorAll('.payment-row').forEach(row => {
            const name = row.dataset.name.toLowerCase();
            const code = row.dataset.code.toLowerCase();
            const phone = row.dataset.phone;
            const service = row.dataset.service;
            
            const orderDate = new Date(row.dataset.date);
            orderDate.setHours(0, 0, 0, 0);

            // 1. Search Match
            const matchSearch = name.includes(searchTerm) || code.includes(searchTerm) || phone.includes(searchTerm);
            
            // 2. Service Match
            const matchService = serviceFilter === "" || service === serviceFilter;
            
            // 3. Date Match
            let matchDate = true;
            if (rangeFilter === "today") {
                matchDate = orderDate.getTime() === today.getTime();
            } else if (rangeFilter === "week") {
                const oneWeekAgo = new Date();
                oneWeekAgo.setDate(today.getDate() - 7);
                oneWeekAgo.setHours(0, 0, 0, 0);
                matchDate = orderDate >= oneWeekAgo && orderDate < tomorrow;
            } else if (rangeFilter === "month") {
                const oneMonthAgo = new Date();
                oneMonthAgo.setMonth(today.getMonth() - 1);
                oneMonthAgo.setHours(0, 0, 0, 0);
                matchDate = orderDate >= oneMonthAgo && orderDate < tomorrow;
            }

            // Show/Hide
            if (matchSearch && matchService && matchDate) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }

    document.getElementById("search-input").addEventListener("input", filterPayments);
    document.getElementById("filter-service").addEventListener("change", filterPayments);
    document.getElementById("filter-range").addEventListener("change", filterPayments);
</script>

</body>
</html>
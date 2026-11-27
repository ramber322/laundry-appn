<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Orders</title>
    <link rel="stylesheet" href="<?= base_url('css/admin_global.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/completed_orders.css') ?>">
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
            <h2 style="font-size: 1.25rem; color: var(--text);">Completed Orders</h2>
            <button class="btn-export" onclick="exportCompletedCsv()"><img
                                src="<?= base_url('images/download-icon-order.svg') ?>"
                                alt=""
                                class="chart-icon"
                            > Export CSV</button>
        </header>

        <div class="content-area">

            <!-- STATS -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-label">Today's Revenue</div>
                    <div class="stat-value green">₱<?= number_format($todayRevenue, 2) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Orders Today</div>
                    <div class="stat-value blue"><?= $todayOrders ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?= count($orders) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Avg. Order Value</div>
                    <div class="stat-value">₱<?= number_format($avgOrder, 2) ?></div>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="toolbar">
                <div class="filters">
                    <select class="filter-select" id="filter-date">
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
                <input type="text" class="search-input" id="search-input" placeholder="Search claim code or name...">
            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">#</th>
                            <th>Claim Code ↕</th>
                            <th>Customer ↕</th>
                            <th>Service ↕</th>
                            <th>Amount ↕</th>
                            <th>Completed At ↕</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No completed orders yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $index => $order): ?>
                                <tr class="order-row" 
                                    data-service="<?= esc($order['service']) ?>"
                                    data-name="<?= esc($order['name']) ?>"
                                    data-code="<?= esc($order['claim_code']) ?>"
                                    data-date="<?= date('Y-m-d', strtotime($order['completed_at'])) ?>"
                                    data-phone="<?= esc($order['phone']) ?>"
                                    data-weight="<?= esc($order['weight']) ?>"
                                    data-price="<?= esc($order['price']) ?>"
                                    data-time="<?= date('g:i A', strtotime($order['completed_at'])) ?>"
                                >
                                    <td style="text-align: center; color: var(--text-muted); font-weight: 600;"><?= $index + 1 ?></td>
                                    <td><span class="claim-code"><?= esc($order['claim_code']) ?></span></td>
                                    <td>
                                        <div class="cust-info">
                                            <span class="cust-name"><?= esc($order['name']) ?></span>
                                            <span class="cust-phone"><?= esc($order['phone']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.85rem; color: <?= $order['service'] === 'Wash & Dry' ? '#d97706' : '#2563eb' ?>;">
                                            <?= esc($order['service']) ?>
                                        </div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);"><?= esc($order['weight']) ?> kg</div>
                                    </td>
                                    <td><span class="amount">₱<?= number_format($order['price'], 2) ?></span></td>
                                    <td>
                                        <div class="date">
                                            <strong><?= date('M j, Y', strtotime($order['completed_at'])) ?></strong>
                                            <?= date('g:i A', strtotime($order['completed_at'])) ?>
                                        </div>
                                    </td>
                                    <td style="text-align: right;">
                                        <!-- The View Button passes the whole row into the JS -->
                                        <button class="btn-view" onclick="openReceipt(this)">View</button>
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

<!-- RECEIPT MODAL -->
<div class="modal-overlay" id="receiptModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Order Receipt</h3>
            <button class="btn-close" onclick="closeModal('receiptModal')">&times;</button>
        </div>
        <div class="modal-body" id="receipt-body">
            <!-- Content injected by JS -->
        </div>
    </div>
</div>

<script>
    // =========================================
// EXPORT CSV (respects active filters)
// =========================================
function exportCompletedCsv() {
    // Grab only the rows that are currently visible (not filtered out)
    const rows = Array.from(document.querySelectorAll('.order-row'))
        .filter(row => row.style.display !== 'none');

    if (rows.length === 0) {
        alert('No orders to export with the current filters.');
        return;
    }

    // Header row
    const csvData = [
        ['Claim Code', 'Customer', 'Phone', 'Service', 'Weight (kg)', 'Amount (PHP)', 'Date', 'Time']
    ];

    // Map each visible row's data-* attributes into a row
    rows.forEach(row => {
        csvData.push([
            row.dataset.code,
            row.dataset.name,
            row.dataset.phone,
            row.dataset.service,
            row.dataset.weight,
            parseFloat(row.dataset.price).toFixed(2),
            row.dataset.date,
            row.dataset.time,
        ]);
    });

    // Build CSV string with proper escaping (handles commas/quotes in names)
    const csv = csvData
        .map(r => r.map(c => `"${String(c ?? '').replace(/"/g, '""')}"`).join(','))
        .join('\r\n');

    // \uFEFF BOM so Excel reads ₱ and accents correctly
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `completed-orders-${new Date().toISOString().slice(0, 10)}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

    // =========================================
    // 1. LIVE FILTERING (Date, Service, Search)
    // =========================================
    function filterTable() {
        const searchTerm = document.getElementById("search-input").value.toLowerCase().trim();
        const serviceFilter = document.getElementById("filter-service").value;
        const dateFilter = document.getElementById("filter-date").value;

        // Set "Today" to exactly midnight (00:00:00) for accurate comparison
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        // Get tomorrow's date to ensure we don't accidentally block today due to timezone hours
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);

        document.querySelectorAll('.order-row').forEach(row => {
            const name = row.dataset.name.toLowerCase();
            const code = row.dataset.code.toLowerCase();
            const service = row.dataset.service;
            
            // Parse the row's date (YYYY-MM-DD)
            const orderDate = new Date(row.dataset.date);
            orderDate.setHours(0, 0, 0, 0); 

            const matchSearch = name.includes(searchTerm) || code.includes(searchTerm);
            const matchService = serviceFilter === "" || service === serviceFilter;
            
            // Strict Date Logic
            let matchDate = true;
            
            if (dateFilter === "today") {
                // Must be exactly today
                matchDate = orderDate.getTime() === today.getTime();
            } 
            else if (dateFilter === "week") {
                const oneWeekAgo = new Date();
                oneWeekAgo.setDate(today.getDate() - 7);
                oneWeekAgo.setHours(0, 0, 0, 0);
                
                // Must be >= 7 days ago AND < tomorrow (blocks future dates)
                matchDate = orderDate >= oneWeekAgo && orderDate < tomorrow;
            } 
            else if (dateFilter === "month") {
                const oneMonthAgo = new Date();
                oneMonthAgo.setMonth(today.getMonth() - 1);
                oneMonthAgo.setHours(0, 0, 0, 0);
                
                // Must be >= 1 month ago AND < tomorrow (blocks future dates)
                matchDate = orderDate >= oneMonthAgo && orderDate < tomorrow;
            }

            // Show/Hide the row based on all 3 filters
            if (matchSearch && matchService && matchDate) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }

    document.getElementById("search-input").addEventListener("input", filterTable);
    document.getElementById("filter-service").addEventListener("change", filterTable);
    document.getElementById("filter-date").addEventListener("change", filterTable);

    // =========================================
    // 2. VIEW RECEIPT MODAL
    // =========================================
    function openModal(id) { document.getElementById(id).classList.add("active"); }
    function closeModal(id) { document.getElementById(id).classList.remove("active"); }

    function openReceipt(btn) {
        const row = btn.closest('.order-row');
        
        document.getElementById('receipt-body').innerHTML = `
            <div style="text-align: center; margin-bottom: 1.5rem;">
        <img 
            src="<?= base_url('images/laundry-icon.png') ?>" 
            alt="LMlogo" 
            style="width: 48px; height: 48px; object-fit: contain; margin-bottom: 0.5rem;"
        >
        <h2 style="font-size: 1.25rem; color: var(--text);">LaundryMate</h2>
    </div>
            
            <div class="receipt-row">
                <span class="label">Receipt No.</span>
                <span class="value" style="font-family: monospace; color: var(--primary);">${row.dataset.code}</span>
            </div>
            <div class="receipt-row">
                <span class="label">Customer</span>
                <span class="value">${row.dataset.name}</span>
            </div>
            <div class="receipt-row">
                <span class="label">Phone</span>
                <span class="value">${row.dataset.phone}</span>
            </div>
            
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed var(--border);"></div>
            
            <div class="receipt-row">
                <span class="label">Service</span>
                <span class="value">${row.dataset.service} (${row.dataset.weight} kg)</span>
            </div>
            <div class="receipt-row">
                <span class="label">Date Paid</span>
                <span class="value">${row.querySelector('.date strong').textContent} · ${row.dataset.time}</span>
            </div>
            <div class="receipt-row">
                <span class="label">Payment Status</span>
                <span class="value" style="color: var(--success);">✓ Paid in Full</span>
            </div>

            <div class="receipt-total">
                <div class="label">Total Amount Paid</div>
                <div class="amount">₱${parseFloat(row.dataset.price).toFixed(2)}</div>
            </div>
        `;

        openModal('receiptModal');
    }
</script>

</body>
</html>
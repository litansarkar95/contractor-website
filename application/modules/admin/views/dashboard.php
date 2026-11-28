<?php
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$count_series  = array_fill(0, 12, 0);
$amount_series = array_fill(0, 12, 0);

if (!empty($monthly_stats)) {
    foreach ($monthly_stats as $row) {
        $idx = (int) $row->month_no - 1;
        if ($idx >= 0 && $idx < 12) {
            $count_series[$idx]  = (int) $row->total_count;
            $amount_series[$idx] = (float) $row->total_amount;
        }
    }
}

$bar_classes = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-secondary'];
?>

<!-- 1. Top Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon bg-soft-blue"><i class="bi bi-file-earmark-text"></i></div>
            <div>
                <h3><?= (int) ($pending_quotations ?? 0) ?></h3>
                <p>Pending Quotations</p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon bg-soft-green"><i class="bi bi-envelope"></i></div>
            <div>
                <h3><?= (int) ($unread_messages ?? 0) ?></h3>
                <p>Unread Messages</p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon bg-soft-orange"><i class="bi bi-people"></i></div>
            <div>
                <h3><?= (int) ($active_staff ?? 0) ?></h3>
                <p>Active Team / Staff</p>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon bg-soft-purple"><i class="bi bi-cash-stack"></i></div>
            <div>
                <h3><?= number_format((float) ($quoted_value ?? 0), 0) ?></h3>
                <p>Quoted Amount Total</p>
            </div>
        </div>
    </div>
</div>

<!-- 2. Monthly Chart & Service Breakdown -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Monthly Quotations Overview</span>
                <form method="get" action="<?= site_url('admin/dashboard') ?>" class="m-0">
                    <select name="year" class="form-select form-select-sm" style="width:95px" onchange="this.form.submit()">
                        <option value="2026" <?= ($selected_year ?? 2026) == 2026 ? 'selected' : '' ?>>2026</option>
                        <option value="2025" <?= ($selected_year ?? 2026) == 2025 ? 'selected' : '' ?>>2025</option>
                    </select>
                </form>
            </div>
            <div class="card-body">
                <canvas id="incomeChart" height="110"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Service Requests</div>
            <div class="card-body">
                <?php if (!empty($service_breakdown)): ?>
                    <?php foreach ($service_breakdown as $i => $srv): ?>
                        <?php $cls = $bar_classes[$i % count($bar_classes)]; ?>
                        <div class="<?= $i < count($service_breakdown) - 1 ? 'mb-3' : '' ?>">
                            <div class="d-flex justify-content-between">
                                <span><?= html_escape($srv->service_type) ?></span>
                                <span><?= (int) $srv->total ?> (<?= (int) $srv->percent ?>%)</span>
                            </div>
                            <div class="progress mt-1">
                                <div class="progress-bar <?= $cls ?>" style="width:<?= (int) $srv->percent ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted mb-0">No quotation service data yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- 3. Recent Quotations Table -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Quotations</span>
        <a href="<?= site_url('admin/quotations') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-list"></i> All Quotations
        </a>
    </div>
    <div class="table-responsive">
        <table class="table plain mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client / Company</th>
                    <th>Service</th>
                    <th>Budget</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_quotations)): ?>
                    <?php foreach ($recent_quotations as $q): ?>
                        <?php
                        $badge = 'warning';
                        if (in_array($q->status, ['quoted', 'approved'], true)) $badge = 'success';
                        elseif ($q->status === 'rejected') $badge = 'danger';
                        elseif ($q->status === 'reviewing') $badge = 'info';
                        ?>
                        <tr>
                            <td><a href="<?= site_url('admin/quotations/view/' . (int) $q->id) ?>"><?= html_escape($q->quotation_no) ?></a></td>
                            <td><?= html_escape($q->company_name ?: $q->full_name) ?></td>
                            <td><?= html_escape($q->service_type) ?></td>
                            <td><?= html_escape($q->estimated_budget ?: '-') ?></td>
                            <td><?= date('Y-m-d', strtotime($q->created_at)) ?></td>
                            <td><span class="badge-soft <?= $badge ?>"><?= ucfirst(html_escape($q->status)) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">No recent quotations.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 4. Recent Contact Messages -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Contact Messages</span>
        <a href="<?= site_url('admin/contact_messages') ?>" class="btn btn-light border btn-sm">View Inbox</a>
    </div>
    <div class="table-responsive">
        <table class="table plain mb-0">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Email / Phone</th>
                    <th>Subject</th>
                    <th>Channel</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_messages)): ?>
                    <?php foreach ($recent_messages as $m): ?>
                        <?php $msg_badge = $m->status === 'unread' ? 'warning' : ($m->status === 'replied' ? 'success' : 'info'); ?>
                        <tr>
                            <td><?= html_escape($m->name) ?></td>
                            <td><?= html_escape($m->email) ?><?= !empty($m->phone) ? ' · ' . html_escape($m->phone) : '' ?></td>
                            <td><?= html_escape($m->subject ?: mb_strimwidth($m->message, 0, 45, '...')) ?></td>
                            <td><?= strtoupper(html_escape($m->send_channel)) ?></td>
                            <td><?= date('Y-m-d', strtotime($m->created_at)) ?></td>
                            <td><span class="badge-soft <?= $msg_badge ?>"><?= ucfirst(html_escape($m->status)) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">No contact messages found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script>
<script>
new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Quotations Count',
            data: <?= json_encode($count_series) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 6,
            maxBarThickness: 28
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f6' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
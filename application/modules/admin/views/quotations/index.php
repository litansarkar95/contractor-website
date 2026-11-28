
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="page-title mb-1">Quotation List</h1>
                </div>
                <form method="get" action="<?= site_url('admin/quotations') ?>" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <?php foreach (['pending', 'reviewing', 'quoted', 'approved', 'rejected'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($status_filter ?? '') === $st ? 'selected' : '' ?>>
                                <?= ucfirst($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" id="quotationTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Quotation No</th>
                        <th>Customer / Company</th>
                        <th>Service</th>
                        <th>Budget</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($quotations)): ?>
                        <?php
                        $start_no = isset($offset) ? ((int) $offset + 1) : 1;
                        foreach ($quotations as $idx => $q):
                            $badge = 'warning';
                            if (in_array($q->status, ['quoted', 'approved'], true)) {
                                $badge = 'success';
                            } elseif ($q->status === 'rejected') {
                                $badge = 'danger';
                            } elseif ($q->status === 'reviewing') {
                                $badge = 'info';
                            }
                        ?>
                            <tr>
                                <td><?= $start_no + $idx ?></td>
                                <td>
                                    <a href="<?= site_url('admin/quotations/view/' . (int) $q->id) ?>">
                                        <strong><?= html_escape($q->quotation_no) ?></strong>
                                    </a>
                                    <div class="small text-muted mt-1 row-actions">
                                        <a href="<?= site_url('admin/quotations/view/' . (int) $q->id) ?>">View / Edit</a>
                                        <?php if ((int) $this->session->userdata('is_admin') !== 1): ?>
                                            |
                                            <form action="<?= site_url('admin/quotations/delete/' . (int) $q->id) ?>"
                                                  method="post"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this quotation?');">
                                                <?php if ($this->config->item('csrf_protection')): ?>
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                <?php endif; ?>
                                                <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-danger small text-decoration-none">
                                                    Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div><?= html_escape($q->full_name) ?></div>
                                    <div class="small text-muted">
                                        <?= !empty($q->company_name) ? html_escape($q->company_name) . ' · ' : '' ?>
                                        <?= html_escape($q->email) ?>
                                        <?= !empty($q->phone) ? ' · ' . html_escape($q->phone) : '' ?>
                                    </div>
                                    <?php if (!empty($q->requirements)): ?>
                                        <div class="small text-muted mt-1">
                                            <?= html_escape(mb_strimwidth($q->requirements, 0, 90, '...')) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= html_escape($q->service_type) ?></td>
                                <td><?= html_escape($q->estimated_budget ?: '-') ?></td>
                                <td class="text-muted small"><?= date('Y-m-d', strtotime($q->created_at)) ?></td>
                                <td>
                                    <span class="badge-soft <?= $badge ?>">
                                        <?= ucfirst(html_escape($q->status)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No quotations found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">
                Show <b><?= (int) ($start ?? 0); ?></b> to <b><?= (int) ($end ?? 0); ?></b>
                of <b><?= (int) ($total_rows ?? 0); ?></b> <?= html_escape($label ?? 'entries'); ?>
            </span>
            <form action="<?= site_url('admin/quotations'); ?>" method="post" id="globalPaginationForm">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <input type="hidden" name="page" value="<?= isset($current_page) ? (int) $current_page : 1; ?>">
                <input type="hidden" name="per_page" value="<?= isset($per_page) ? (int) $per_page : 10; ?>">
                <?= $pagination ?? ''; ?>
            </form>
        </div>
    </div>
</div>
<?php
$badge = 'warning';
if (in_array($quotation->status, ['quoted', 'approved'], true)) {
    $badge = 'success';
} elseif ($quotation->status === 'rejected') {
    $badge = 'danger';
} elseif ($quotation->status === 'reviewing') {
    $badge = 'info';
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1">
            Quotation <?= html_escape($quotation->quotation_no) ?>
            <span class="badge-soft <?= $badge ?> ms-2"><?= ucfirst(html_escape($quotation->status)) ?></span>
        </h1>
        <div class="text-muted small">
            Submitted on <?= date('d M Y, h:i A', strtotime($quotation->created_at)) ?>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= site_url('admin/quotations') ?>" class="btn btn-light border">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>

        <?php if ((int) $this->session->userdata('is_admin') !== 1): ?>
            <form action="<?= site_url('admin/quotations/delete/' . (int) $quotation->id) ?>"
                  method="post"
                  class="d-inline"
                  onsubmit="return confirm('Delete this quotation?');">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>



<div class="row g-3">
    <!-- Left Column: Client & Project Details -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Customer &amp; Project Information</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="small text-muted">Full Name</div>
                        <div class="fw-semibold"><?= html_escape($quotation->full_name) ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="small text-muted">Company</div>
                        <div class="fw-semibold"><?= html_escape($quotation->company_name ?: '-') ?></div>
                    </div>

                    <div class="col-md-6">
                        <div class="small text-muted">Email</div>
                        <div>
                            <a href="mailto:<?= html_escape($quotation->email) ?>">
                                <?= html_escape($quotation->email) ?>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="small text-muted">Phone</div>
                        <div>
                            <?php if (!empty($quotation->phone)): ?>
                                <a href="tel:<?= html_escape($quotation->phone) ?>">
                                    <?= html_escape($quotation->phone) ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Service Type</div>
                        <div class="fw-semibold"><?= html_escape($quotation->service_type) ?></div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Estimated Budget</div>
                        <div class="fw-semibold"><?= html_escape($quotation->estimated_budget ?: '-') ?></div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Timeline</div>
                        <div class="fw-semibold"><?= html_escape($quotation->timeline ?: '-') ?></div>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <div class="small text-muted mb-1">Project Details / Requirements</div>
                    <div class="p-3 bg-light rounded" style="white-space: pre-line;">
                        <?= html_escape($quotation->requirements) ?>
                    </div>
                </div>

                <?php if (!empty($quotation->attachment_path)): ?>
                    <div class="mt-3">
                        <div class="small text-muted mb-1">Attachment</div>
                        <a href="<?= base_url($quotation->attachment_path) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-paperclip"></i> Download / View File
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Status & Quote Update Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Update Quotation Status</div>
            <div class="card-body">
                <form action="<?= site_url('admin/quotations/update_status/' . (int) $quotation->id) ?>" method="post">
                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['pending', 'reviewing', 'quoted', 'approved', 'rejected'] as $st): ?>
                                <option value="<?= $st ?>" <?= $quotation->status === $st ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quoted Amount</label>
                        <input type="number"
                               step="0.01"
                               name="quoted_amount"
                               class="form-control"
                               placeholder="e.g. 2500.00"
                               value="<?= $quotation->quoted_amount !== null ? html_escape($quotation->quoted_amount) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Admin Note</label>
                        <textarea name="admin_note" class="form-control" rows="4" placeholder="Internal remarks or proposal notes..."><?= html_escape($quotation->admin_note ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
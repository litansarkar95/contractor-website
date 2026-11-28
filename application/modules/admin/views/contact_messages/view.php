<?php
$badge = 'warning';
if ($message->status === 'replied') {
    $badge = 'success';
} elseif ($message->status === 'read') {
    $badge = 'info';
}

$clean_phone = preg_replace('/[^0-9]/', '', (string) $message->phone);
$reply_subject = 'Re: ' . ($message->subject ?: 'Your Inquiry');
$mailto_link = 'mailto:' . rawurlencode($message->email) . '?subject=' . rawurlencode($reply_subject);
$wa_text = 'Hello ' . $message->name . ', regarding your message: ' . ($message->subject ?: '');
$wa_link = $clean_phone !== '' ? 'https://wa.me/' . $clean_phone . '?text=' . rawurlencode($wa_text) : '';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1">
            Message from <?= html_escape($message->name) ?>
            <span class="badge-soft <?= $badge ?> ms-2"><?= ucfirst(html_escape($message->status)) ?></span>
        </h1>
        <div class="text-muted small">
            Received on <?= date('d M Y, h:i A', strtotime($message->created_at)) ?>
            · Channel: <strong><?= strtoupper(html_escape($message->send_channel ?: 'email')) ?></strong>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="<?= site_url('admin/contact_messages') ?>" class="btn btn-light border">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>

        <?php if ((int) $this->session->userdata('is_admin') !== 1): ?>
            <form action="<?= site_url('admin/contact_messages/delete/' . (int) $message->id) ?>"
                  method="post"
                  class="d-inline"
                  onsubmit="return confirm('Delete this message?');">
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
    <!-- Left: Sender Info & Message Body -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Message Details</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="small text-muted">Sender Name</div>
                        <div class="fw-semibold"><?= html_escape($message->name) ?></div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Email Address</div>
                        <div>
                            <a href="<?= html_escape($mailto_link) ?>">
                                <?= html_escape($message->email) ?>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-muted">Phone Number</div>
                        <div>
                            <?php if (!empty($message->phone)): ?>
                                <a href="tel:<?= html_escape($message->phone) ?>">
                                    <?= html_escape($message->phone) ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="small text-muted">Subject</div>
                        <div class="fw-semibold"><?= html_escape($message->subject ?: '(No Subject)') ?></div>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <div class="small text-muted mb-1">Message</div>
                    <div class="p-3 bg-light rounded" style="white-space: pre-line;">
                        <?= html_escape($message->message) ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2">
                    <a href="<?= html_escape($mailto_link) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-envelope"></i> Reply via Email
                    </a>
                    <?php if ($wa_link !== ''): ?>
                        <a href="<?= html_escape($wa_link) ?>" target="_blank" class="btn btn-outline-success">
                            <i class="bi bi-whatsapp"></i> Reply via WhatsApp
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Status Update -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Update Message Status</div>
            <div class="card-body">
                <form action="<?= site_url('admin/contact_messages/update_status/' . (int) $message->id) ?>" method="post">
                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['unread', 'read', 'replied'] as $st): ?>
                                <option value="<?= $st ?>" <?= $message->status === $st ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
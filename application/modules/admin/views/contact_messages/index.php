
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="page-title mb-1">Contact Messages</h1>
                </div>
                <form method="get" action="<?= site_url('admin/contact_messages') ?>" class="d-flex flex-wrap gap-2">
                    <input type="text"
                           name="q"
                           class="form-control form-control-sm"
                           style="width:200px"
                           placeholder="Search name, email, subject..."
                           value="<?= html_escape($search_query ?? '') ?>">
                    <select name="status" class="form-select form-select-sm" style="width:130px" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <?php foreach (['unread', 'read', 'replied'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($status_filter ?? '') === $st ? 'selected' : '' ?>>
                                <?= ucfirst($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" id="contactMessagesTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Sender</th>
                        <th>Subject &amp; Message</th>
                        <th>Channel</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($messages)): ?>
                        <?php
                        $start_no = isset($offset) ? ((int) $offset + 1) : 1;
                        foreach ($messages as $idx => $m):
                            $badge = 'warning';
                            if ($m->status === 'replied') {
                                $badge = 'success';
                            } elseif ($m->status === 'read') {
                                $badge = 'info';
                            }
                        ?>
                            <tr class="<?= $m->status === 'unread' ? 'fw-semibold' : '' ?>">
                                <td><?= $start_no + $idx ?></td>
                                <td>
                                    <a href="<?= site_url('admin/contact_messages/view/' . (int) $m->id) ?>">
                                        <?= html_escape($m->name) ?>
                                    </a>
                                    <div class="small text-muted fw-normal">
                                        <?= html_escape($m->email) ?>
                                        <?= !empty($m->phone) ? ' · ' . html_escape($m->phone) : '' ?>
                                    </div>
                                    <div class="small text-muted mt-1 row-actions fw-normal">
                                        <a href="<?= site_url('admin/contact_messages/view/' . (int) $m->id) ?>">View / Reply</a>
                                        <?php if ((int) $this->session->userdata('is_admin') !== 1): ?>
                                            |
                                            <form action="<?= site_url('admin/contact_messages/delete/' . (int) $m->id) ?>"
                                                  method="post"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this message?');">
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
                                    <?php if (!empty($m->subject)): ?>
                                        <div><?= html_escape($m->subject) ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted fw-normal">
                                        <?= html_escape(mb_strimwidth($m->message, 0, 100, '...')) ?>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= strtoupper(html_escape($m->send_channel ?: 'email')) ?></td>
                                <td class="text-muted small"><?= date('Y-m-d', strtotime($m->created_at)) ?></td>
                                <td>
                                    <span class="badge-soft <?= $badge ?>">
                                        <?= ucfirst(html_escape($m->status)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No contact messages found.</td>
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
            <form action="<?= site_url('admin/contact_messages'); ?>" method="post" id="globalPaginationForm">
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
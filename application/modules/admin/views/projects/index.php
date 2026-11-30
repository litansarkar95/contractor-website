<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="page-title mb-1">CMS Project List</h1>
                </div>
                <a href="<?= base_url() ?>admin/cms_projects/create" class="btn btn-primary border">
                    <i class="bi bi-plus-lg"></i> Create New
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Project Title</th>
                        <th width="110">Image</th>
                        <th>Client / Location</th>
                        <th>Category / Status</th>
                        <th>Progress</th>
                        <th>Order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = isset($offset) ? ((int) $offset + 1) : 1; ?>
                    <?php if (!empty($projects)): ?>
                        <?php foreach ($projects as $p): ?>
                            <?php
                            $img_src = '';
                            if (!empty($p->image)) {
                                $img_src = preg_match('/^(https?:\/\/|\/)/i', $p->image)
                                    ? $p->image
                                    : base_url($p->image);
                            }
                            ?>
                            <tr>
                                <td><a href="<?= site_url('admin/cms_projects/edit/' . (int) $p->id) ?>"><?php echo $i++; ?></a></td>
                                <td>
                                    <a href="<?= site_url('admin/cms_projects/edit/' . (int) $p->id) ?>"><?= html_escape($p->title) ?></a>
                                    <div class="small text-muted mt-1">
                                        <?= html_escape($p->contract_value) ?> &bull; <?= html_escape($p->duration) ?>
                                    </div>
                                    <div class="small text-muted mt-1 row-actions">
                                        <a href="<?= site_url('admin/cms_projects/edit/' . (int) $p->id) ?>">Edit</a> |
                                        <form action="<?= site_url('admin/cms_projects/delete/' . (int) $p->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this CMS project?');">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-danger small text-decoration-none">Delete</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    <?php if ($img_src): ?>
                                        <img src="<?= html_escape($img_src) ?>" alt="<?= html_escape($p->title) ?>" style="height:40px;object-fit:contain;">
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <div><?= html_escape($p->client) ?></div>
                                    <span class="text-muted"><?= html_escape($p->location) ?> (<?= html_escape($p->quantity) ?>)</span>
                                </td>
                                <td class="small">
                                    <span class="badge-soft"><?= html_escape($p->category_name ?: 'Uncategorized') ?></span>
                                    <?php if ($p->status === 'done'): ?>
                                        <span class="badge-soft success">Done</span>
                                    <?php else: ?>
                                        <span class="badge-soft warning">Running</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <?php if ($p->status === 'running' && $p->progress !== null): ?>
                                        <?= (int) $p->progress ?>%
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $p->sort_order ?></td>
                                <td>
                                    <?php if ((int) $p->is_active === 1): ?>
                                        <span class="badge-soft success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-soft danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">Show <b><?= (int) $start; ?></b> to <b><?= (int) $end; ?></b> of <b><?= (int) $total_rows; ?></b> <?= html_escape($label); ?></span>
            <form action="<?php echo site_url('admin/cms_projects'); ?>" method="post" id="globalPaginationForm">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <input type="hidden" name="page" value="<?php echo isset($current_page) ? $current_page : 1; ?>">
                <input type="hidden" name="per_page" value="<?php echo isset($per_page) ? $per_page : 10; ?>">
                <?= $pagination; ?>
            </form>
        </div>
    </div>
</div>
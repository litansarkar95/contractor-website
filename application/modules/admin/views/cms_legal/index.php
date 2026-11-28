<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h1 class="page-title mb-1">CMS Legal Documents List</h1>
                </div>
                <a href="<?= base_url('admin/cms_legal/create') ?>" class="btn btn-primary border">
                    <i class="bi bi-plus-lg"></i> Create New
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th width="110">Banner</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Sections</th>
                        <th>Last Updated</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; if (!empty($allDocs)): ?>
                        <?php foreach ($allDocs as $row): ?>
                            <?php
                            $banner_src = '';
                            if (!empty($row->banner_image)) {
                                $banner_src = preg_match('/^(https?:\/\/|\/)/i', $row->banner_image)
                                    ? $row->banner_image
                                    : base_url($row->banner_image);
                            }
                            ?>
                            <tr data-name="DOC-<?= (int) $row->id ?>">
                                <td><?php echo $i++; ?></td>
                                <td>
                                    <?php if (!empty($banner_src)): ?>
                                        <div class="avatar-sm">
                                            <img src="<?= html_escape($banner_src) ?>" alt="<?= html_escape($row->title) ?>">
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= html_escape($row->title ?: '-') ?></td>
                                <td><code><?= html_escape($row->slug ?: '-') ?></code></td>
                                <td><?= (int) ($row->total_sections ?? 0) ?></td>
                                <td><?= !empty($row->last_updated) ? html_escape(date('d M Y', strtotime($row->last_updated))) : '-' ?></td>
                                <td>
                                    <?php if ((int) $row->is_active === 1): ?>
                                        <span class="badge-soft success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-soft danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="act-col text-end">
                                    <div class="act-group">
                                        <a class="act-btn edit"
                                           href="<?= site_url('admin/cms_legal/edit/' . (int) $row->id) ?>"
                                           title="Edit" aria-label="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= site_url('admin/cms_legal/delete/' . (int) $row->id) ?>"
                                           class="act-btn del"
                                           title="Delete" aria-label="Delete"
                                           onclick="return confirm('Are you sure you want to delete this record along with its sections?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No legal documents found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">
                Show <b><?= (int) ($start ?? 0); ?></b> to <b><?= (int) ($end ?? 0); ?></b> of <b><?= (int) ($total_rows ?? 0); ?></b> <?= html_escape($label ?? 'entries'); ?>
            </span>
            <form action="<?php echo site_url('admin/cms_legal'); ?>" method="post" id="globalPaginationForm">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <input type="hidden" name="page" value="<?php echo isset($current_page) ? (int) $current_page : 1; ?>">
                <input type="hidden" name="per_page" value="<?php echo isset($per_page) ? (int) $per_page : 10; ?>">
                <?= $pagination ?? ''; ?>
            </form>
        </div>
    </div>
</div>
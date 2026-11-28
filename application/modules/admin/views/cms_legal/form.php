<?php
$is_edit    = !empty($doc);
$action_url = $is_edit
    ? site_url('admin/cms_legal/update/' . (int) $doc->id)
    : site_url('admin/cms_legal/store');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Legal Document' : 'Add Legal Document' ?></h1>
    </div>
    <a href="<?= site_url('admin/cms_legal') ?>" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back to list
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= validation_errors('<div>', '</div>') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= $action_url ?>" method="post" enctype="multipart/form-data">
    <?php if ($this->config->item('csrf_protection')): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-xl-12">
            <!-- Basic Information Card -->
            <div class="card mb-3">
                <div class="card-header">Basic information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Document Title *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. Privacy Policy"
                                   value="<?= set_value('title', $is_edit ? $doc->title : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug (URL Identifier) *</label>
                            <input type="text" name="slug" class="form-control"
                                   placeholder="e.g. privacy-policy"
                                   value="<?= set_value('slug', $is_edit ? $doc->slug : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="subtitle" class="form-control"
                                   placeholder="How we collect, use and protect your information"
                                   value="<?= set_value('subtitle', $is_edit ? $doc->subtitle : '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Last Updated Date *</label>
                            <input type="date" name="last_updated" class="form-control"
                                   value="<?= set_value('last_updated', $is_edit ? $doc->last_updated : date('Y-m-d')) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Banner Image</label>
                            <input type="file" name="banner_file" class="form-control" accept="image/*">
                            <?php if ($is_edit && !empty($doc->banner_image)): ?>
                                <?php $prev_src = preg_match('/^(https?:\/\/|\/)/i', $doc->banner_image) ? $doc->banner_image : base_url($doc->banner_image); ?>
                                <img src="<?= html_escape($prev_src) ?>" style="height:50px;margin-top:8px;border-radius:4px;">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Or Banner Image Path</label>
                            <input type="text" name="banner_image" class="form-control"
                                   placeholder="images/banner-legal.jpg"
                                   value="<?= set_value('banner_image', $is_edit ? $doc->banner_image : 'images/banner-legal.jpg') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <?php $st = (int) set_value('is_active', $is_edit ? (int) $doc->is_active : 1); ?>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= $st === 1 ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= $st === 0 ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sections Card (1. Introduction, 2. Information We Collect, ...) -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Sections (Privacy Policy / Terms Clauses)</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addSectionBtn">
                        <i class="bi bi-plus-lg"></i> Add Section
                    </button>
                </div>
                <div class="card-body" id="sectionsContainer">
                    <?php
                    $rows = !empty($sections) ? $sections : [
                        (object) [
                            'section_number' => 1,
                            'heading'        => '',
                            'body_html'      => '',
                            'bullet_lines'   => ''
                        ]
                    ];
                    ?>

                    <?php foreach ($rows as $idx => $sec): ?>
                        <?php
                        $bullets_str = '';
                        if (!empty($sec->bullet_lines)) {
                            $bullets_str = $sec->bullet_lines;
                        } elseif (!empty($sec->bullet_points)) {
                            $arr = is_array($sec->bullet_points) ? $sec->bullet_points : json_decode($sec->bullet_points, true);
                            if (is_array($arr)) {
                                $bullets_str = implode("\n", $arr);
                            }
                        }
                        ?>
                        <div class="border rounded p-3 mb-3 section-row" data-index="<?= $idx ?>">
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <label class="form-label">Sec # *</label>
                                    <input type="number" name="sections[<?= $idx ?>][section_number]" class="form-control"
                                           value="<?= (int) ($sec->section_number ?? ($idx + 1)) ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Heading *</label>
                                    <input type="text" name="sections[<?= $idx ?>][heading]" class="form-control"
                                           placeholder="e.g. Introduction"
                                           value="<?= html_escape($sec->heading ?? '') ?>" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-danger w-100 remove-section-btn">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Paragraph / HTML Content</label>
                                    <textarea name="sections[<?= $idx ?>][body_html]" rows="3" class="form-control"
                                              placeholder="<p>...</p>"><?= html_escape($sec->body_html ?? '') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Bullet Points (One per line)</label>
                                    <textarea name="sections[<?= $idx ?>][bullet_lines]" rows="3" class="form-control"
                                              placeholder="Line 1&#10;Line 2"><?= html_escape($bullets_str) ?></textarea>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save' ?>
                </button>
                <a href="<?= site_url('admin/cms_legal') ?>" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const container = document.getElementById('sectionsContainer');
    const addBtn = document.getElementById('addSectionBtn');
    let secIndex = container.querySelectorAll('.section-row').length;

    addBtn.addEventListener('click', function () {
        const nextNum = container.querySelectorAll('.section-row').length + 1;
        const idx = secIndex++;

        const div = document.createElement('div');
        div.className = 'border rounded p-3 mb-3 section-row';
        div.setAttribute('data-index', idx);
        div.innerHTML = `
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Sec # *</label>
                    <input type="number" name="sections[${idx}][section_number]" class="form-control" value="${nextNum}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Heading *</label>
                    <input type="text" name="sections[${idx}][heading]" class="form-control" placeholder="Section heading" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger w-100 remove-section-btn">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Paragraph / HTML Content</label>
                    <textarea name="sections[${idx}][body_html]" rows="3" class="form-control" placeholder="<p>...</p>"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bullet Points (One per line)</label>
                    <textarea name="sections[${idx}][bullet_lines]" rows="3" class="form-control" placeholder="Line 1&#10;Line 2"></textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
    });

    container.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-section-btn');
        if (!btn) return;
        const rows = container.querySelectorAll('.section-row');
        if (rows.length > 1) {
            btn.closest('.section-row').remove();
        } else {
            alert('At least one section is required.');
        }
    });
})();
</script>
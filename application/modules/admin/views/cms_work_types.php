<?php
$is_edit_service   = ($edit_type === 'service' && !empty($edit_row));
$is_edit_equipment = ($edit_type === 'equipment' && !empty($edit_row));
$is_edit_step      = ($edit_type === 'step' && !empty($edit_row));

$srv_action  = $is_edit_service   ? site_url('admin/cms_work_types/save_service/' . (int) $edit_row->id)   : site_url('admin/cms_work_types/save_service');
$eq_action   = $is_edit_equipment ? site_url('admin/cms_work_types/save_equipment/' . (int) $edit_row->id) : site_url('admin/cms_work_types/save_equipment');
$step_action = $is_edit_step      ? site_url('admin/cms_work_types/save_step/' . (int) $edit_row->id)      : site_url('admin/cms_work_types/save_step');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1">Work Types, Equipment & Process</h1>
    </div>
    <?php if ($edit_type): ?>
        <a href="<?= site_url('admin/cms_work_types') ?>" class="btn btn-light border">
            <i class="bi bi-arrow-left"></i> Reset Form
        </a>
    <?php endif; ?>
</div>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= html_escape($this->session->flashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">

    <!-- ১. কাজের ধরন (Service + Checklist) -->
    <div class="col-xl-12">
        <form action="<?= $srv_action ?>" method="post" enctype="multipart/form-data">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <?php endif; ?>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><?= $is_edit_service ? 'Edit Work Type (Service)' : 'Add Work Type (Service)' ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Service Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="রাস্তা নির্মাণ" value="<?= set_value('title', $is_edit_service ? $edit_row->title : '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Slug (Optional)</label>
                            <input type="text" name="slug" class="form-control" placeholder="road" value="<?= set_value('slug', $is_edit_service ? $edit_row->slug : '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bootstrap Icon</label>
                            <input type="text" name="icon" class="form-control" placeholder="bi-signpost-split" value="<?= set_value('icon', $is_edit_service ? $edit_row->icon : '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Project Link</label>
                            <input type="text" name="project_link" class="form-control" placeholder="projects.html?f=road" value="<?= set_value('project_link', $is_edit_service ? $edit_row->project_link : '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                            <?php if ($is_edit_service && !empty($edit_row->image)): ?>
                                <?php $img_u = preg_match('/^(https?:\/\/|\/)/i', $edit_row->image) ? $edit_row->image : base_url($edit_row->image); ?>
                                <img src="<?= html_escape($img_u) ?>" alt="" style="height:40px;margin-top:6px;">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= set_value('sort_order', $is_edit_service ? (int) $edit_row->sort_order : 0) ?>">
                        </div>
                        <div class="col-md-2 d-flex flex-column justify-content-end gap-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="bg_soft" value="1" id="bgSoftChk" <?= ($is_edit_service && (int)$edit_row->bg_soft === 1) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="bgSoftChk">Soft BG</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="img_right" value="1" id="imgRightChk" <?= ($is_edit_service && (int)$edit_row->img_right === 1) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="imgRightChk">Image Right</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="3" class="form-control"><?= set_value('description', $is_edit_service ? $edit_row->description : '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Checklist Items (One per line / প্রতি লাইনে একটি)</label>
                            <textarea name="items_text" rows="3" class="form-control" placeholder="পিচঢালাই সড়ক নির্মাণ&#10;আরসিসি ও এইচবিবি রাস্তা"><?= set_value('items_text', $is_edit_service ? $edit_items_text : '') ?></textarea>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> <?= $is_edit_service ? 'Update Service' : 'Save Service' ?>
                        </button>
                        <?php if ($is_edit_service): ?>
                            <a href="<?= site_url('admin/cms_work_types') ?>" class="btn btn-light border">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ২. যন্ত্রপাতি (Equipment) -->
    <div class="col-lg-6">
        <form action="<?= $eq_action ?>" method="post">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <?php endif; ?>
            <div class="card h-100">
                <div class="card-header"><?= $is_edit_equipment ? 'Edit Equipment' : 'Add Equipment' ?></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Equipment Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="ডাম্প ট্রাক" value="<?= set_value('name', $is_edit_equipment ? $edit_row->name : '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity *</label>
                            <input type="text" name="qty" class="form-control" placeholder="৬ টি" value="<?= set_value('qty', $is_edit_equipment ? $edit_row->qty : '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Work Type / Purpose</label>
                            <input type="text" name="work_type" class="form-control" placeholder="উপকরণ পরিবহন" value="<?= set_value('work_type', $is_edit_equipment ? $edit_row->work_type : '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bootstrap Icon</label>
                            <input type="text" name="icon" class="form-control" placeholder="bi-truck" value="<?= set_value('icon', $is_edit_equipment ? $edit_row->icon : '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= set_value('sort_order', $is_edit_equipment ? (int) $edit_row->sort_order : 0) ?>">
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> <?= $is_edit_equipment ? 'Update Equipment' : 'Save Equipment' ?>
                        </button>
                        <?php if ($is_edit_equipment): ?>
                            <a href="<?= site_url('admin/cms_work_types') ?>" class="btn btn-light border">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ৩. কাজের প্রক্রিয়া (Work Steps) -->
    <div class="col-lg-6">
        <form action="<?= $step_action ?>" method="post">
            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <?php endif; ?>
            <div class="card h-100">
                <div class="card-header"><?= $is_edit_step ? 'Edit Work Step' : 'Add Work Step' ?></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Step No *</label>
                            <input type="text" name="step_no" class="form-control" placeholder="১" value="<?= set_value('step_no', $is_edit_step ? $edit_row->step_no : '') ?>" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Step Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="পরিকল্পনা ও জরিপ" value="<?= set_value('title', $is_edit_step ? $edit_row->title : '') ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= set_value('sort_order', $is_edit_step ? (int) $edit_row->sort_order : 0) ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="2" class="form-control"><?= set_value('description', $is_edit_step ? $edit_row->description : '') ?></textarea>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> <?= $is_edit_step ? 'Update Step' : 'Save Step' ?>
                        </button>
                        <?php if ($is_edit_step): ?>
                            <a href="<?= site_url('admin/cms_work_types') ?>" class="btn btn-light border">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>

<!-- সব আইটেমের লিস্ট টেবিল -->
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 mb-0">All Work Types, Equipment & Process Steps</h2>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 850px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Title / Details</th>
                        <th width="110">Image / Icon</th>
                        <th>Type</th>
                        <th>Meta</th>
                        <th width="80">Order</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php if (!empty($all_rows)): ?>
                        <?php foreach ($all_rows as $r): ?>
                            <?php
                            $edit_url = site_url('admin/cms_work_types/index/' . $r->type . '/' . (int) $r->id);
                            $del_url  = site_url('admin/cms_work_types/delete/' . $r->type . '/' . (int) $r->id);
                            $img_src  = '';
                            if (!empty($r->image)) {
                                $img_src = preg_match('/^(https?:\/\/|\/)/i', $r->image) ? $r->image : base_url($r->image);
                            }
                            ?>
                            <tr>
                                <td><a href="<?= $edit_url ?>"><?= $i++ ?></a></td>
                                <td>
                                    <a href="<?= $edit_url ?>"><?= html_escape($r->title) ?></a>
                                    <?php if (!empty($r->sub)): ?>
                                        <div class="small text-muted mt-1"><?= html_escape($r->sub) ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted mt-1 row-actions">
                                        <a href="<?= $edit_url ?>">Edit</a> |
                                        <form action="<?= $del_url ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this item?');">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-danger small text-decoration-none">Delete</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    <?php if ($img_src): ?>
                                        <img src="<?= html_escape($img_src) ?>" alt="" style="height:40px;object-fit:contain;">
                                    <?php elseif (!empty($r->icon)): ?>
                                        <i class="bi <?= html_escape($r->icon) ?> fs-5"></i>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <span class="badge bg-<?= html_escape($r->badge_cls) ?>"><?= html_escape($r->type_label) ?></span>
                                </td>
                                <td class="small text-muted"><?= html_escape($r->meta) ?></td>
                                <td><?= (int) $r->sort_order ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
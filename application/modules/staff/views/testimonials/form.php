<?php
$is_edit    = !empty($testimonial);
$action_url = $is_edit
    ? site_url('staff/testimonials/update/' . (int) $testimonial->id)
    : site_url('staff/testimonials/store');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Testimonial' : 'Add Testimonial' ?></h1>
    </div>
    <a href="<?= site_url('staff/testimonials') ?>" class="btn btn-light border">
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
            <div class="card mb-3">
                <div class="card-header">Employee testimonial details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Employee Name *</label>
                            <input type="text" name="employee_name" class="form-control"
                                   placeholder="e.g. Employee Name"
                                   value="<?= set_value('employee_name', $is_edit ? $testimonial->employee_name : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Designation *</label>
                            <input type="text" name="designation" class="form-control"
                                   placeholder="e.g. Senior Delivery Manager"
                                   value="<?= set_value('designation', $is_edit ? $testimonial->designation : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Avatar Image</label>
                            <input type="file" name="avatar_file" class="form-control" accept="image/*">
                            <?php if ($is_edit && !empty($testimonial->avatar_image)): ?>
                                <?php $prev_src = preg_match('/^(https?:\/\/|\/)/i', $testimonial->avatar_image) ? $testimonial->avatar_image : base_url($testimonial->avatar_image); ?>
                                <img src="<?= html_escape($prev_src) ?>" style="height:50px;margin-top:8px;border-radius:50%;">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Or Avatar Image Path</label>
                            <input type="text" name="avatar_image" class="form-control"
                                   placeholder="assets/images/avatar-1.jpg"
                                   value="<?= set_value('avatar_image', $is_edit ? $testimonial->avatar_image : 'assets/images/avatar-1.jpg') ?>">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Testimonial Quote *</label>
                            <textarea name="quote_text" rows="4" class="form-control"
                                      placeholder="Write employee feedback..." required><?= set_value('quote_text', $is_edit ? $testimonial->quote_text : '') ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= set_value('sort_order', $is_edit ? (int) $testimonial->sort_order : 0) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <?php $st = (int) set_value('is_active', $is_edit ? (int) $testimonial->is_active : 1); ?>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= $st === 1 ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= $st === 0 ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save' ?>
                        </button>
                        <a href="<?= site_url('staff/testimonials') ?>" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
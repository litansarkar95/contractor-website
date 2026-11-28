<?php
$is_edit    = !empty($faq);
$action_url = $is_edit
    ? site_url('admin/cms_faq/update/' . (int) $faq->id)
    : site_url('admin/cms_faq/store');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1"><?= $is_edit ? 'Edit FAQ' : 'Add FAQ' ?></h1>
    </div>
    <a href="<?= site_url('admin/cms_faq') ?>" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back to list
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= validation_errors('<div>', '</div>') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= $action_url ?>" method="post">
    <?php if ($this->config->item('csrf_protection')): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-xl-12">
            <div class="card mb-3">
                <div class="card-header">FAQ details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Question (Title) *</label>
                            <input type="text" name="question" class="form-control"
                                   placeholder="Enter question..."
                                   value="<?= set_value('question', $is_edit ? $faq->question : '') ?>" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Answer (Details) *</label>
                            <textarea name="answer" rows="5" class="form-control"
                                      placeholder="Write detailed answer..." required><?= set_value('answer', $is_edit ? $faq->answer : '') ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= set_value('sort_order', $is_edit ? (int) $faq->sort_order : 0) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <?php $st = (int) set_value('is_active', $is_edit ? (int) $faq->is_active : 1); ?>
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
                        <a href="<?= site_url('admin/cms_faq') ?>" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
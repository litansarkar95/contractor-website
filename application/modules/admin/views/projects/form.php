<?php
$is_edit = !empty($project);
$action_url = $is_edit
    ? site_url('admin/cms_projects/update/' . (int) $project->id)
    : site_url('admin/cms_projects/store');

$existing_gallery = [];
if ($is_edit && !empty($project->gallery_images)) {
    $decoded = json_decode($project->gallery_images, TRUE);
    $raw_list = is_array($decoded) ? $decoded : explode(',', (string) $project->gallery_images);
    foreach ($raw_list as $g_item) {
        $g_item = trim((string) $g_item);
        if ($g_item !== '') {
            $existing_gallery[] = preg_match('/^(https?:\/\/|\/)/i', $g_item)
                ? $g_item
                : base_url($g_item);
        }
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Project' : 'Add Project' ?></h1>
    </div>
    <a href="<?= site_url('admin/cms_projects') ?>" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back to list
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= validation_errors('<div>', '</div>') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= html_escape($this->session->flashdata('error')) ?>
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
                <div class="card-header">Basic information</div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Project Title *</label>
                            <input type="text" name="title" class="form-control"
                                   value="<?= set_value('title', $is_edit ? $project->title : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <?php $selected_cat = (int) set_value('category_id', $is_edit ? (int) $project->category_id : 0); ?>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int) $cat->id ?>" <?= $selected_cat === (int) $cat->id ? 'selected' : '' ?>>
                                            <?= html_escape($cat->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Project Status *</label>
                            <?php $p_status = set_value('status', $is_edit ? $project->status : 'running'); ?>
                            <select name="status" class="form-select">
                                <option value="running" <?= $p_status === 'running' ? 'selected' : '' ?>>Running (চলমান)</option>
                                <option value="done" <?= $p_status === 'done' ? 'selected' : '' ?>>Done (সম্পন্ন)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug (Optional)</label>
                            <input type="text" name="slug" class="form-control" placeholder="auto-generated if empty"
                                   value="<?= set_value('slug', $is_edit ? $project->slug : '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Client / নিয়োগকারী *</label>
                            <input type="text" name="client" class="form-control" placeholder="এলজিইডি / সওজ"
                                   value="<?= set_value('client', $is_edit ? $project->client : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location / স্থান *</label>
                            <input type="text" name="location" class="form-control" placeholder="রাজশাহী"
                                   value="<?= set_value('location', $is_edit ? $project->location : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Quantity / পরিমাণ *</label>
                            <input type="text" name="quantity" class="form-control" placeholder="৪.৫ কি.মি. / ৬০ মিটার"
                                   value="<?= set_value('quantity', $is_edit ? $project->quantity : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Contract Value / চুক্তি মূল্য *</label>
                            <input type="text" name="contract_value" class="form-control" placeholder="৳ ৩.২ কোটি"
                                   value="<?= set_value('contract_value', $is_edit ? $project->contract_value : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Duration / সময়কাল *</label>
                            <input type="text" name="duration" class="form-control" placeholder="২০২৬ – চলমান"
                                   value="<?= set_value('duration', $is_edit ? $project->duration : '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Progress % (Running Projects)</label>
                            <input type="number" name="progress" min="0" max="100" class="form-control" placeholder="0 - 100"
                                   value="<?= set_value('progress', $is_edit && $project->progress !== null ? (int) $project->progress : '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Project Image</label>
                            <input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                            <?php if ($is_edit && !empty($project->image)): ?>
                                <?php
                                $prev_src = preg_match('/^(https?:\/\/|\/)/i', $project->image)
                                    ? $project->image
                                    : base_url($project->image);
                                ?>
                                <img src="<?= html_escape($prev_src) ?>" alt="<?= html_escape($project->title) ?>" style="height:50px;margin-top:8px;">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Gallery Images</label>
                            <input type="file" name="gallery_files[]" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg" multiple>
                            <?php if (!empty($existing_gallery)): ?>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <?php foreach ($existing_gallery as $g_src): ?>
                                        <img src="<?= html_escape($g_src) ?>" alt="Gallery image" style="height:45px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Short Description / সংক্ষিপ্ত বিবরণ</label>
                            <textarea name="short_description" rows="2" class="form-control"><?= set_value('short_description', $is_edit ? $project->short_description : '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Full Description / বিস্তারিত বিবরণ</label>
                            <textarea name="description" rows="5" class="form-control"><?= set_value('description', $is_edit ? $project->description : '') ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Highlights (One per line / প্রতি লাইনে একটি)</label>
                            <textarea name="highlights" rows="3" class="form-control" placeholder="আরসিসি গার্ডার ও পাইলিং কাজ&#10;মানসম্মত বিটুমিন কার্পেটিং"><?= set_value('highlights', $is_edit ? $project->highlights : '') ?></textarea>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= set_value('sort_order', $is_edit ? (int) $project->sort_order : 0) ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <?php $st = (int) set_value('is_active', $is_edit ? (int) $project->is_active : 1); ?>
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
                        <a href="<?= site_url('admin/cms_projects') ?>" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
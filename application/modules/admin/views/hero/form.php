
<?php
$is_edit    = !empty($slide);
$action_url = $is_edit
    ? site_url('admin/cms_hero/update/' . (int) $slide->id)
    : site_url('admin/cms_hero/store_slide');
?>
     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit CMS Hero' : 'Create CMS Hero' ?> </h1>
        
        </div>
        <a href="<?= base_url() ?>admin/cms_hero" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Back to list</a>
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
              <div class="card-header">Basic information</div>
              <div class="card-body">
                <div class="row g-3 mb-3">

  <div class="col-md-6">
                <label class="form-label">Tag (Optional)</label>
                <input type="text" name="tag" class="form-control"
                       value="<?= set_value('tag', $is_edit ? $slide->tag : '') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Heading Highlight (.hl & Image Alt)</label>
                <input type="text" name="heading_hl" class="form-control"
                       value="<?= set_value('heading_hl', $is_edit ? $slide->heading_hl : '') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Heading Before (Optional)</label>
                <textarea name="heading_before" rows="2" class="form-control"><?= set_value('heading_before', $is_edit ? $slide->heading_before : '') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Heading After (Optional)</label>
                <textarea name="heading_after" rows="2" class="form-control"><?= set_value('heading_after', $is_edit ? $slide->heading_after : '') ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="2" class="form-control"><?= set_value('description', $is_edit ? $slide->description : '') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Upload Banner Image (JPG, PNG, WEBP)</label>
                <input type="file" name="image_file" class="form-control">
                <?php if ($is_edit && !empty($slide->image_url)): ?>
                    <div class="mt-2">
                        <img src="<?= html_escape(($slide->image_url)) ?>" alt="" style="height:60px;border-radius:4px;">
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label class="form-label">Or Existing Image Path / URL</label>
                <input type="text" name="image_url" class="form-control" placeholder="images/hero-1.jpg"
                       value="<?= set_value('image_url', $is_edit ? $slide->image_url : '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Button Text</label>
                <input type="text" name="button_text" class="form-control"
                       value="<?= set_value('button_text', $is_edit ? $slide->button_text : 'Get in touch') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Button URL</label>
                <input type="text" name="button_url" class="form-control"
                       value="<?= set_value('button_url', $is_edit ? $slide->button_url : '#') ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control"
                       value="<?= set_value('sort_order', $is_edit ? (int) $slide->sort_order : 0) ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <?php $st = (int) set_value('status', $is_edit ? (int) $slide->status : 1); ?>
                <select name="status" class="form-select">
                    <option value="1" <?= $st === 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $st === 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
                
                        
                  
            

          
          </div>
<div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save' ?>
                    </button>
                    <a href="<?= site_url('admin/cms_hero') ?>" class="btn btn-light border">Cancel</a>
                </div>
       
        </div>

     
      </form>

<?php
$is_edit    = !empty($page);
$action_url = $is_edit ? site_url('admin/gallery/update/' . $page->id) : site_url('admin/gallery/store');
?>
     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Gallery ' : 'Create Gallery ' ?> </h1>
        
        </div>
        <a href="<?= base_url() ?>admin/cms_pages" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Back to list</a>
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
                  <label class="form-label"> Title <span class="req">*</span></label>
            <input type="text" name="title" class="form-control" value="<?= set_value('title', $is_edit ? $page->title : '') ?>" required>
            </div>


            <div class="col-md-6">
                  <label class="form-label"> Image (JPG, PNG, WEBP)</label>
                 <input type="file" name="image" class="form-control">
                  <?php if ($is_edit && !empty($page->image_path)): ?>
                <div class="mt-2">
                    <img src="<?= base_url(html_escape($page->image_path)) ?>" alt="" style="height:70px;margin-top:8px;" />
                </div>
            <?php endif; ?>
       
            </div>

      
         

                <div class="col-md-6">
                <label class="form-label">Order</label>
                <input type="number" name="sort_order" class="form-control"
                       value="<?= set_value('sort_order', $is_edit ? (int) $page->sort_order : 0) ?>">
            </div>

      


        <div class="col-md-6">
            <label class="form-label">Status</label>
            <?php $st = set_value('status', $is_edit ? $page->status : 1); ?>
            <select name="status" class="form-select">
                <option value="1" <?= $st == 1 ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= $st == 0 ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>


              
          
          </div>
            <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save' ?>
                    </button>
                    <a href="<?= site_url('admin/cms_pages') ?>" class="btn btn-light border">Cancel</a>
                </div>
       
        </div>

     
      </form>


<?php
$is_edit    = !empty($card);
$action_url = $is_edit
    ? site_url('admin/cms_hero/update_card/' . (int) $card->id)
    : site_url('admin/cms_hero/store_card');
?>
     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit CMS Hero Card' : 'Create CMS Hero Card'  ?> </h1>
        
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
                <label class="form-label">Card Title ( New Line Please Enter )</label>
                <textarea name="title" rows="2" class="form-control" required><?= set_value('title', $is_edit ? $card->title : '') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Badge Text (Optional, Ex: (Coming Soon))</label>
                <input type="text" name="badge_text" class="form-control"
                       value="<?= set_value('badge_text', $is_edit ? $card->badge_text : '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Bootstrap Icon Class (bi- ছাড়া বা bi- সহ)</label>
                <input type="text" name="icon" class="form-control" placeholder="bi-cpu"
                       value="<?= set_value('icon', $is_edit ? $card->icon : 'bi-cpu') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Target URL</label>
                <input type="text" name="url" class="form-control"
                       value="<?= set_value('url', $is_edit ? $card->url : '#') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Active Style (.on)</label>
                <?php $act = (int) set_value('is_active_card', $is_edit ? (int) $card->is_active_card : 0); ?>
                <select name="is_active_card" class="form-select">
                    <option value="0" <?= $act === 0 ? 'selected' : '' ?>>No</option>
                    <option value="1" <?= $act === 1 ? 'selected' : '' ?>>Yes</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Order</label>
                <input type="number" name="sort_order" class="form-control"
                       value="<?= set_value('sort_order', $is_edit ? (int) $card->sort_order : 0) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <?php $st = (int) set_value('status', $is_edit ? (int) $card->status : 1); ?>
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

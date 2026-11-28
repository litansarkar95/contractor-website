
  <?php
$is_edit    = ($mode === 'edit' && !empty($menu));
$action_url = $is_edit ? site_url('admin/cms_menu/update/' . (int) $menu->id) : site_url('admin/cms_menu/create');
?>
     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit CMS Menu' : 'Create CMS Menu' ?> </h1>
        
        </div>
        <a href="<?= base_url() ?>admin/cms_menu" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Back to list</a>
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
                        <label class="form-label">Menu Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= set_value('title', $is_edit ? $menu->title : '') ?>"
                              >
                    </div>
                     <div class="col-md-3">
                        <label class="form-label">Location <span class="text-danger">*</span></label>
                        <?php $cur_loc = set_value('location', $is_edit ? $menu->location : 'header'); ?>
                        <select name="location" class="form-select" required>
                            <?php foreach (['header' => 'Header', 'footer' => 'Footer', 'sidebar' => 'Sidebar', 'mobile' => 'Mobile'] as $k => $v): ?>
                                <option value="<?= $k ?>" <?= ($cur_loc === $k) ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <?php $cur_status = (string) set_value('status', $is_edit ? $menu->status : '1'); ?>
                        <select name="status" class="form-select" required>
                            <option value="1" <?= ($cur_status === '1') ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= ($cur_status === '0') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                                    <div class="col-md-6">
                        <label class="form-label">Parent Menu (Optional)</label>
                        <?php $cur_parent = (string) set_value('parent_id', $is_edit ? ($menu->parent_id ?? '') : ''); ?>
                        <select name="parent_id" class="form-select" id="parent_id"  >
                            <option value=""> Root Menu</option>
                            <?php foreach ($parent_options as $p): ?>
                                <option value="<?= (int) $p->id ?>" <?= ($cur_parent === (string) $p->id) ? 'selected' : '' ?>>
                                    <?= html_escape($p->title) ?> [<?= html_escape($p->location) ?>]
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php
$can_edit_link = !$is_edit || ((int) ($menu->is_admin ?? 0) !== 1);
if ($can_edit_link):
?>
    <div class="col-md-6">
        <label class="form-label">Link to CMS Page (Optional)</label>
        <?php $cur_page = (string) set_value('page_id', $is_edit ? ($menu->page_id ?? '') : ''); ?>
        <select name="page_id" class="form-select" id="page_id">
            <option value="">Select URL</option>
            <?php foreach ($pages as $pg): ?>
                <option value="<?= (int) $pg->id ?>" <?= ($cur_page === (string) $pg->id) ? 'selected' : '' ?>>
                    <?= html_escape($pg->title) ?> (<?= html_escape($pg->slug) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">URL</label>
        <input type="text"
               name="url"
               class="form-control"
               value="<?= html_escape(set_value('url', $is_edit ? ($menu->url ?? '#') : '#')) ?>"
               placeholder="e.g. /services or https://example.com">
    </div>
<?php endif; ?>  

                    <div class="col-md-3">
                        <label class="form-label">Target</label>
                        <?php $cur_target = set_value('target', $is_edit ? $menu->target : '_self'); ?>
                        <select name="target" class="form-select">
                            <option value="_self" <?= ($cur_target === '_self') ? 'selected' : '' ?>>Same Tab (_self)</option>
                            <option value="_blank" <?= ($cur_target === '_blank') ? 'selected' : '' ?>>New Tab (_blank)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control"
                               value="<?= set_value('sort_order', $is_edit ? $menu->sort_order : 1) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bootstrap Icon Class (Optional)</label>
                        <input type="text" name="icon" class="form-control"
                               value="<?= set_value('icon', $is_edit ? $menu->icon : '') ?>"
                               placeholder="e.g. bi-code-slash">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Menu Image (Optional)</label>
                        <input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                        <?php if ($is_edit && !empty($menu->image_url)): ?>
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <img src="<?= base_url($menu->image_url) ?>" alt="" style="height:36px;border-radius:4px;">
                                <small class="text-muted"><?= html_escape($menu->image_url) ?></small>
                            </div>
                        <?php endif; ?>
                    </div>
                  
               <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_fixed_url" value="1" id="isFixedUrl"
                                   <?= set_checkbox('is_fixed_url', '1', ($is_edit && (int) $menu->is_fixed_url === 1)) ?>>
                            <label class="form-check-label" for="isFixedUrl">
                                Fixed System URL (lock URL from accidental changes)
                            </label>
                        </div>
                    </div>

          
          </div>
<div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2"></i> <?= $is_edit ? 'Update Menu' : 'Save Menu' ?>
                    </button>
                    <a href="<?= site_url('cms_menu') ?>" class="btn btn-light border">Cancel</a>
                </div>
       
        </div>

     
      </form>
<script>
$(function () {
    $('#parent_id, #page_id').select2({ width: '100%' });
});
    </script>
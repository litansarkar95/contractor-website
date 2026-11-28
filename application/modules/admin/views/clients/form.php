
<?php
$is_edit = !empty($client);
$action_url  = $is_edit
    ? site_url('admin/cms_clients/update/' . (int) $client->id)
    : site_url('admin/cms_clients/store');
?>
     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Client' : 'Add Client' ?> </h1>
        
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
            <label class="form-label">Client Name *</label>
            <input type="text" name="name" class="form-control"
                   value="<?= set_value('name', $is_edit ? $client->name : '') ?>" required>
        </div>

   <div class="col-md-6">
            <label class="form-label">Upload Logo Image</label>
            <input type="file" name="logo_file" class="form-control">
            <?php if ($is_edit && !empty($client->logo_image)): ?>
                <?php
                $prev_src = preg_match('/^(https?:\/\/|\/)/i', $client->logo_image)
                    ? $client->logo_image
                    : base_url($client->logo_image);
                ?>
                <img src="<?= html_escape($prev_src) ?>" style="height:50px;margin-top:8px;">
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Or Logo Image Path</label>
            <input type="text" name="logo_image" class="form-control" placeholder="images/client-1.jpg"
                   value="<?= set_value('logo_image', $is_edit ? $client->logo_image : '') ?>">
        </div>

      <div class="col-md-6">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                   value="<?= set_value('sort_order', $is_edit ? (int) $client->sort_order : 0) ?>">
        </div>

     <div class="col-md-6">
            <label class="form-label">Status</label>
            <?php $st = (int) set_value('status', $is_edit ? (int) $client->status : 1); ?>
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
                    <a href="<?= site_url('admin/cms_clients') ?>" class="btn btn-light border">Cancel</a>
                </div>
       
        </div>

     
      </form>

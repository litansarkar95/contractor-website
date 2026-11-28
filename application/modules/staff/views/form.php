<?php
$is_edit = !empty($row);
$action_url  = $is_edit
    ? site_url('staff/update/' . (int) $row->id)
    : site_url('staff/store');
$roles   = !empty($roles) ? $roles : [];
?>

     
     <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 ">
        <div>
          <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Staff & Login Account' : 'Add Staff & Login Account' ?> </h1>
        
        </div>
        <a href="<?= base_url() ?>staff" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Back to list</a>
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
            <div class="card ">
              <div class="card-header">Basic information</div>
              <div class="card-body">
                <div class="row g-3 ">

            <div class="col-md-6 ">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control"
                       value="<?= set_value('full_name', $is_edit ? $row->full_name : '') ?>" required>
            </div>

            <div class="col-md-6 ">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" placeholder="e.g. Co-Founder & CEO"
                       value="<?= set_value('designation', $is_edit ? ($row->designation ?? '') : '') ?>">
            </div>

            <div class="col-md-6 ">
                <label class="form-label">Mobile Number (01XXXXXXXXX)<span class="text-danger">*</span></label>
                <input type="text" name="mobile_number" class="form-control" placeholder="017XXXXXXXX"
                       value="<?= set_value('mobile_number', $is_edit ? ($row->mobile_number ?? '') : '') ?>">
            </div>

            <div class="col-md-6 ">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com"
                       value="<?= set_value('email', $is_edit ? ($row->email ?? '') : '') ?>">
            </div>

      <div class="col-md-6 ">
    <label class="form-label">Login Username <span class="text-danger">*</span></label>
    <input type="text" name="username" class="form-control" placeholder="e.g. rahim_it"
           value="<?= set_value('username', $cred->username ?? '') ?>" required>
</div>

            <div class="col-md-6 ">
                <label class="form-label">Password <?= $is_edit ? '(Blank = keep current)' : '(Blank = phone or 123456)' ?></label>
                <input type="password" name="password" class="form-control">
            </div>

    <div class="col-md-6 ">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <?php $current_role = (int) set_value('role_id', $cred->role_id ?? ($roles[0]->id ?? 0)); ?>
                <select name="role_id" id="role_id" class="form-select" required>
                    <option value="">Select Role</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int) $r->id ?>" <?= $current_role === (int) $r->id ? 'selected' : '' ?>>
                            <?= html_escape($r->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6 ">
                <label class="form-label">Login Status</label>
                <?php $act = (int) set_value('is_active', $cred->is_active ?? 1); ?>
                <select name="is_active" class="form-select">
                    <option value="1" <?= $act === 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $act === 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="col-md-6 ">
                <label class="form-label">Upload Photo</label>
                <input type="file" name="avatar_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($is_edit && !empty($row->avatar_path)): ?>
                    <?php
                    $prev_src = preg_match('/^(https?:\/\/|\/)/i', $row->avatar_path)
                        ? $row->avatar_path
                        : base_url($row->avatar_path);
                    ?>
                    <img src="<?= html_escape($prev_src) ?>" style="height:55px;margin-top:8px;border-radius:6px;">
                <?php endif; ?>
            </div>

            <div class="col-md-3 ">
                <label class="form-label">LinkedIn URL</label>
                <input type="text" name="linkedin_url" class="form-control"
                       value="<?= set_value('linkedin_url', $is_edit ? ($row->linkedin_url ?? '') : '') ?>">
            </div>

            <div class="col-md-3 ">
                <label class="form-label">Facebook URL</label>
                <input type="text" name="facebook_url" class="form-control"
                       value="<?= set_value('facebook_url', $is_edit ? ($row->facebook_url ?? '') : '') ?>">
            </div>

            <div class="col-md-3 ">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control"
                       value="<?= set_value('sort_order', $is_edit ? (int) $row->sort_order : 0) ?>">
            </div>

            <div class="col-md-3 ">
                <label class="form-label">Home Page Visibility</label>
                <?php $show_val = (int) set_value('is_show', $is_edit ? (int) $row->is_show : 0); ?>
                <select name="is_show" class="form-select">
                    <option value="1" <?= $show_val === 1 ? 'selected' : '' ?>>Show on Home Page</option>
                    <option value="0" <?= $show_val === 0 ? 'selected' : '' ?>>Hide from Home Page</option>
                </select>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Bio</label>
                <textarea name="bio" rows="4" class="form-control" required><?= set_value('bio', $about->bio ?? '') ?></textarea>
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

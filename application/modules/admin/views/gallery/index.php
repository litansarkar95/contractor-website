

 
    <div class="card">
    
       <div class="card-body ">
        <div class="row ">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"> Gallery List</h1>
        
        </div>
        <a href="<?= base_url() ?>admin/gallery/create" class="btn btn-primary border"><i class="bi bi-plus-lg"></i> Create New</a>
      </div>
        </div>
    
  
        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    if (!empty($allPdt)): ?>
            <?php foreach ($allPdt as $pg): ?>
                    <tr>
                                <td><a href="<?= site_url('admin/gallery/edit/' . (int) $pg->id) ?>"><?php echo $i++; ?></a></td>
                                <td>
                                    <a href="<?= site_url('admin/gallery/edit/' . (int) $pg->id) ?>"><?= html_escape($pg->title) ?></a>
                                    <?php if (!empty($pg->subtitle)): ?>
                                        <div class="small text-muted"><?= html_escape($pg->subtitle) ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted mt-1 row-actions">
                                        
                                        <a href="<?= site_url('admin/gallery/edit/' . (int) $pg->id) ?>">Edit</a> |
                                        <form action="<?= site_url('admin/gallery/delete/' . (int) $pg->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this CMS page?');">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-danger small text-decoration-none">Delete</button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($pg->image_path)): ?>
                                        <div class="avatar-sm"><img src="<?= base_url($pg->image_path) ?>" alt=""></div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                             
                                <td><?= (int) $pg->sort_order ?></td>
                                <td>
                                    <?php if ((int) $pg->status === 1): ?>
                                        <span class="badge-soft success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-soft danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                       <?php endforeach; ?>
                        <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">Show  <?= (int) $start; ?> to <?= (int) $end; ?></b> of <b><?= (int) $total_rows; ?></b> <?= html_escape($label); ?>  </span>
           
          <form action="<?php echo site_url('admin/gallery'); ?>" method="post" id="globalPaginationForm">
    
    <input type="hidden" name="page" value="<?php echo isset($current_page) ? $current_page : 1; ?>">
    <input type="hidden" name="per_page" value="<?php echo isset($per_page) ? $per_page : 10; ?>">

    <?= $pagination; ?>

</form>
        </div>
    </div>
  </div>
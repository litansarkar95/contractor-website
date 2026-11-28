

 
    <div class="card">
    
           

       <div class="card-body ">
        <div class="row ">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"> Staff List</h1>
        
        </div>
        <a href="<?= base_url() ?>staff/create" class="btn btn-primary border"><i class="bi bi-plus-lg"></i> Create New</a>
      </div>
        </div>
    
  
        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                         <th width="60">#</th>
                       <th width="75">Photo</th>
                <th>Full Name</th>
                <th>Designation</th>
                <th>Mobile Number</th>
                <th>Order</th>
                <th>Home Page</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    if (!empty($staff)): ?>
            <?php foreach ($staff as $pg): ?>
                 <?php
                    $raw_img = !empty($pg->avatar_path) ? $pg->avatar_path : 'images/team-1.jpg';
                    $img_src = preg_match('/^(https?:\/\/|\/)/i', $raw_img) ? $raw_img : base_url($raw_img);
                    $shown   = ((int) $pg->is_show === 1);
                    ?>
                    <tr>
                                <td><a href="<?= site_url('staff/edit/' . (int) $pg->id) ?>"><?php echo $i++; ?></a></td>
                                <td><img src="<?= html_escape($img_src) ?>" alt="<?= html_escape($pg->full_name) ?>" style="width:45px;height:45px;object-fit:cover;border-radius:6px;"></td>
                                <td>
                                    <a href="<?= site_url('staff/edit/' . (int) $pg->id) ?>"><?= html_escape($pg->full_name) ?></a>
                                    <?php if (!empty($pg->subtitle)): ?>
                                        <div class="small text-muted"><?= html_escape($pg->subtitle) ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted mt-1 row-actions">
                                        
                                        <a href="<?= site_url('staff/edit/' . (int) $pg->id) ?>">Edit</a> |
                                        <form action="<?= site_url('staff/delete/' . (int) $pg->id) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this CMS page?');">
                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-danger small text-decoration-none">Delete</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= html_escape($pg->designation) ?></td>
                                 <td><?= html_escape($pg->mobile_number ?? '-') ?></td>
                        <td><?= (int) $pg->sort_order ?></td>
                       
                              
                                <td>
                                  
                                        <span class="badge-soft success">  <?= $shown ? 'Show' : 'Hide' ?></span>
                                 
                                </td>
                            </tr>
                       <?php endforeach; ?>
                        <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">Show  <?= (int) $start; ?> to <?= (int) $end; ?></b> of <b><?= (int) $total_rows; ?></b> <?= html_escape($label); ?>  </span>
           
          <form action="<?php echo site_url('staff'); ?>" method="post" id="globalPaginationForm">
    
    <input type="hidden" name="page" value="<?php echo isset($current_page) ? $current_page : 1; ?>">
    <input type="hidden" name="per_page" value="<?php echo isset($per_page) ? $per_page : 10; ?>">

    <?= $pagination; ?>

</form>
        </div>
    </div>
  </div>


 
    <div class="card">
    
           

       <div class="card-body ">
        <div class="row ">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"> CMS Menu List</h1>
        
        </div>
        <a href="<?= base_url() ?>admin/cms_menu/create" class="btn btn-primary border"><i class="bi bi-plus-lg"></i>  Create New</a>
      </div>
        </div>
    
  
        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                        <th style="width: 44px">#</th>
                        <th>Title </th>
                        <th>Location</th>
                        <th>Parent</th>
                         <th>URL / Target</th>
                        <th>Order</th>
                        <th>Icon / Img</th>
                        <th>Status</th>
                        <th class="text-end act-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    if (!empty($allPdt)): ?>
            <?php foreach ($allPdt as $row): ?>
                    <tr data-name="CRD-000123">
                          <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row->title); ?></td>
                            <td><?= html_escape($row->location) ?></td>
                                                           <td><?= !empty($row->parent_title) ? html_escape($row->parent_title) : '<span class="text-muted">Root</span>' ?></td>
                                                           <td class="text-muted small">
                                    <?= html_escape($row->url ?: '#') ?>
                                    <?php if ($row->target === '_blank'): ?>
                                        <span class="badge-soft gray ms-1">_blank</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $row->sort_order ?></td>
                                <td>
                                    <?php if (!empty($row->image_url)): ?>
                                        <div class="avatar-sm"><img src="<?= base_url($row->image_url) ?>" alt=""></div>
                                    <?php elseif (!empty($row->icon)): ?>
                                        <i class="bi <?= html_escape($row->icon) ?>"></i>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int) $row->status === 1): ?>
                                        <span class="badge-soft success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-soft danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            
                       
                           
                        <td class="act-col text-end">
                           
                            <div class="act-group">
                            <a class="act-btn edit" href="<?= base_url()."admin/cms_menu/edit/$row->id" ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                            
                            <a href="<?php echo base_url("admin/cms_menu/delete/$row->id"); ?>" 
                            class="act-btn del" 
                            onclick="return confirm('Are you sure you want to delete this record along with its files?');">
                                
                                                                <i class="bi bi-trash"></i>
                            </a>
                                
                               
                            </div>
                           
                        </td>
                    </tr>
                       <?php endforeach; ?>
                        <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted">Show  <?= (int) $start; ?> to <?= (int) $end; ?></b> of <b><?= (int) $total_rows; ?></b> <?= html_escape($label); ?>  </span>
           
          <form action="<?php echo site_url('admin/cms_menu'); ?>" method="post" id="globalPaginationForm">
    
    <input type="hidden" name="page" value="<?php echo isset($current_page) ? $current_page : 1; ?>">
    <input type="hidden" name="per_page" value="<?php echo isset($per_page) ? $per_page : 10; ?>">

    <?= $pagination; ?>

</form>
        </div>
    </div>
  </div>
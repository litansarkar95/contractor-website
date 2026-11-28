

 
    <div class="card">
    
           

       <div class="card-body ">
        <div class="row ">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h1 class="page-title mb-1"> CMS Hero List</h1>
        
        </div>
        <a href="<?= base_url() ?>admin/cms_hero/create" class="btn btn-primary border"><i class="bi bi-plus-lg"></i> Create New</a>
      </div>
        </div>
    
  
        <div class="table-responsive">
            <table class="table mb-0" id="cardTable" style="min-width: 900px">
                <thead>
                    <tr>
                         <th width="60">#</th>
                    <th width="110">Image</th>
                    <th>Tag</th>
                    <th>Heading (Before / Highlight / After)</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    if (!empty($allPdt)): ?>
            <?php foreach ($allPdt as $row): ?>
                    <tr data-name="CRD-000123">
                          <td><?php echo $i++; ?></td>
                            <td>
                                    <?php if (!empty($row->image_url)): ?>
                                        <div class="avatar-sm"><img src="<?= base_url($row->image_url) ?>" alt=""></div>
                                    <?php elseif (!empty($row->icon)): ?>
                                        <i class="bi <?= html_escape($row->icon) ?>"></i>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <td><?= html_escape($row->tag ?: '-') ?></td>
                             <td><?= html_escape($row->button_text ?: '-') ?></td>
                           
                                <td><?= (int) $row->sort_order ?></td>
                               
                                <td>
                                    <?php if ((int) $row->status === 1): ?>
                                        <span class="badge-soft success">Active</span>
                                    <?php else: ?>
                                        <span class="badge-soft danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            
                       
                           
                        <td class="act-col text-end">
                            <div class="act-group">
                            <a class="act-btn edit" href="<?= site_url('admin/cms_hero/edit_slide/' . (int) $row->id) ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                            
                            <a href="<?= site_url('admin/cms_hero/delete_slide/' . (int) $row->id) ?>" 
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
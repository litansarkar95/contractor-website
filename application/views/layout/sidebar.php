 <aside class="sidebar" id="sidebar">
      <div class="brand">
        <i class="bi bi-person logo"></i><span class="brand-text">ADMIN PANEL</span>
        <button class="sidebar-close" id="closeSidebar" aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
      </div>
      <ul class="menu">
     <li>
                    <a class="menu-link <?php echo ($active == 'dashboard') ? 'active' : ''; ?>" href="<?= base_url(); ?>admin"
                        ><i class="icon bi bi-house-fill"></i><span class="label">Dashboard</span></a
                    >
                </li>
       <?php 
                    $id_card_setup = ['cms_menu', 'cms_hero','cms_hero_card','cms_pages', 'cms_clients','cms_about','cms_service','cms_projects'];
                    $is_active = in_array($active, $id_card_setup);
                ?>
                 <li >
                    <a class="menu-link <?php echo $is_active ? 'active' : ''; ?> " data-bs-toggle="collapse" href="#sub-id_card_setup" aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>">
                        <i class="icon bi bi-person-vcard"></i><span class="label">CMS Setup</span
                        ><i class="bi bi-chevron-left chev"></i>
                    </a>
                    <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-id_card_setup">
                       
                        <li><a href="<?= base_url(); ?>admin/cms_menu" class="<?php echo ($active == 'cms_menu') ? 'active' : ''; ?>">CMS Menu </a></li>
                        <li><a href="<?= base_url(); ?>admin/cms_hero" class="<?php echo ($active == 'cms_hero') ? 'active' : ''; ?>">CMS Hero </a></li>
                        <li><a href="<?= base_url(); ?>admin/cms_hero/card" class="<?php echo ($active == 'cms_hero_card') ? 'active' : ''; ?>">CMS Hero Card </a></li>
                        <!-- <li><a href="<?= base_url(); ?>admin/cms_pages" class="<?php echo ($active == 'cms_pages') ? 'active' : ''; ?>">CMS Page </a></li> -->
                        <li><a href="<?= base_url(); ?>admin/cms_projects" class="<?php echo ($active == 'cms_projects') ? 'active' : ''; ?>">CMS Projects </a></li>
                        <li><a href="<?= base_url(); ?>admin/cms_clients" class="<?php echo ($active == 'cms_clients') ? 'active' : ''; ?>">CMS Clients </a></li>
                        <li><a href="<?= base_url(); ?>admin/cms_work_types" class="<?php echo ($active == 'cms_service') ? 'active' : ''; ?>">CMS Service </a></li>
                        <li><a href="<?= base_url(); ?>admin/cms_about" class="<?php echo ($active == 'cms_about') ? 'active' : ''; ?>">CMS About </a></li>
                     
                    </ul>
                </li>
            <?php 
                    $id_team_setup = ['staff', 'create_staff','gallery','cms_testimonials'];
                    $is_active = in_array($active, $id_team_setup);
                ?>
                 <li >
                    <a class="menu-link <?php echo $is_active ? 'active' : ''; ?> " data-bs-toggle="collapse" href="#sub-id_team_setup" aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>">
                        <i class="icon bi bi-person"></i><span class="label">Team Member</span
                        ><i class="bi bi-chevron-left chev"></i>
                    </a>
                    <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-id_team_setup">
                       
                        <li><a href="<?= base_url(); ?>staff" class="<?php echo ($active == 'staff') ? 'active' : ''; ?>">Member List</a></li>
                        <li><a href="<?= base_url(); ?>staff/create" class="<?php echo ($active == 'create_staff') ? 'active' : ''; ?>">Create Member </a></li>
                        <li><a href="<?= base_url(); ?>admin/gallery" class="<?php echo ($active == 'gallery') ? 'active' : ''; ?>">Gallery</a></li>
                        <li><a href="<?= base_url(); ?>admin/testimonials " class="<?php echo ($active == 'cms_testimonials') ? 'active' : ''; ?>">Testimonials </a></li>
                   
                    </ul>
                </li>
                <?php
$id_inquiry_setup = ['quotations', 'contact_messages'];
$is_inquiry_active = in_array(($active ?? ''), $id_inquiry_setup);
?>
<li>
    <a class="menu-link <?php echo $is_inquiry_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-id_inquiry_setup" aria-expanded="<?php echo $is_inquiry_active ? 'true' : 'false'; ?>">
        <i class="icon bi bi-chat-dots"></i><span class="label">Inquiries</span><i class="bi bi-chevron-left chev"></i>
    </a>
    <ul class="submenu collapse <?php echo $is_inquiry_active ? 'show' : ''; ?>" id="sub-id_inquiry_setup">
        <li><a href="<?= base_url('admin/quotations'); ?>" class="<?php echo (($active ?? '') == 'quotations') ? 'active' : ''; ?>">Quotations</a></li>
        <li><a href="<?= base_url('admin/contact_messages'); ?>" class="<?php echo (($active ?? '') == 'contact_messages') ? 'active' : ''; ?>">Messages</a></li>
    </ul>
</li>
            <?php
        $id_cms_legal_setup = ['cms_legal', 'cms_faq'];
        $is_inquiry_active = in_array(($active ?? ''), $id_cms_legal_setup);
        ?>
        <li>
            <a class="menu-link <?php echo $is_inquiry_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-id_cms_legal_setup" aria-expanded="<?php echo $is_inquiry_active ? 'true' : 'false'; ?>">
                <i class="icon bi bi-hammer"></i><span class="label">Legal & Faq</span><i class="bi bi-chevron-left chev"></i>
            </a>
            <ul class="submenu collapse <?php echo $is_inquiry_active ? 'show' : ''; ?>" id="sub-id_cms_legal_setup">
                <li><a href="<?= base_url('admin/cms_legal'); ?>" class="<?php echo (($active ?? '') == 'cms_legal') ? 'active' : ''; ?>">Legal</a></li>
                <li><a href="<?= base_url('admin/cms_faq'); ?>" class="<?php echo (($active ?? '') == 'cms_faq') ? 'active' : ''; ?>">Faq</a></li>
            </ul>
        </li>
                
      
        <li><a class="menu-link <?php echo ($active == 'settings') ? 'active' : ''; ?>"   href="<?= base_url(); ?>admin/settings"><i class="icon bi bi-gear-fill"></i><span class="label">Settings</span></a></li>
        <li><a class="menu-link" href="#"><i class="icon bi bi-life-preserver"></i><span class="label">Help</span></a></li>
      </ul>
      <!-- <div class="sidebar-footer">
        <div class="foot-text"><strong>ID Studio</strong><small>Pro plan</small></div>
        <div class="storage-bar"><span></span></div>
      </div> -->
    </aside>
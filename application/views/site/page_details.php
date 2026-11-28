<?php
$banner = !empty($page->banner_image)
    ? base_url($page->banner_image)
    : base_url('images/banner-detail.jpg');

$main_img = !empty($gallery_images[0])
    ? base_url($gallery_images[0])
    : base_url('images/detail-1.jpg');

$rel_pos = !empty($page->related_position) ? $page->related_position : 'none';
?>

<section class="phead" style="background-image: url('<?= html_escape($banner) ?>')">
    <div class="container">
        <h1><?= html_escape($page->title) ?></h1>
        <?php if (!empty($page->subtitle)): ?>
            <p><?= html_escape($page->subtitle) ?></p>
        <?php endif; ?>
        <nav class="crumb">
            <a href="<?= base_url() ?>">Home</a>
            <i class="bi bi-chevron-right"></i>
            <span><?= html_escape($page->title) ?></span>
        </nav>
    </div>
</section>

<section class="dtl">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <img class="main" src="<?= html_escape($main_img) ?>" alt="<?= html_escape($page->title) ?>" />

                <div class="meta">
                    <?php if (!empty($page->created_at)): ?>
                        <span><i class="bi bi-calendar3"></i> <?= date('d F Y', strtotime($page->created_at)) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($page->category_name)): ?>
                        <span><i class="bi bi-folder2"></i> <?= html_escape($page->category_name) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($page->author_name)): ?>
                        <span><i class="bi bi-person"></i> <?= html_escape($page->author_name) ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($page->content_title)): ?>
                    <h2><?= html_escape($page->content_title) ?></h2>
                <?php endif; ?>

                <?php if (!empty($page->content)): ?>
                    <div class="mb-4"><?= $page->content ?></div>
                <?php endif; ?>

                <?php if (!empty($page_highlights)): ?>
                    <h4>Key Points</h4>
                    <ul class="tick">
                        <?php foreach ($page_highlights as $hl): ?>
                            <li>
                                <i class="bi <?= html_escape($hl->icon ?: 'bi-check-circle-fill') ?>"></i>
                                <?= html_escape($hl->point_text) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($page->file)): ?>
                    <?php
                    $file_url = base_url($page->file);
                    $file_ext = strtoupper(pathinfo($page->file, PATHINFO_EXTENSION));
                    ?>
                    <div class="dl-card">
                        <div class="dl-ic"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div class="dl-tx">
                            <h6><?= html_escape($page->title) ?></h6>
                            <span><?= html_escape($file_ext ?: 'FILE') ?></span>
                        </div>
                        <a class="btn btn-g" href="<?= html_escape($file_url) ?>" download>
                            <i class="bi bi-download"></i> Download File
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="col-lg-4">
                <div class="qside mb-4">
                    <h4>Need more information?</h4>
                    <p class="text-white-50">Talk to our team about your requirements.</p>
                    <a href="<?= site_url('contact') ?>" class="btn btn-mint">Contact Us</a>
                </div>

                <?php if ($rel_pos === 'right' && !empty($related_pages)): ?>
                    <div class="sidelist">
                        <h5>Related Pages</h5>
                        <?php foreach ($related_pages as $rp): ?>
                            <a href="<?= site_url('page/' . $rp->slug) ?>">
                                <i class="bi bi-file-text"></i>
                                <?= html_escape($rp->title) ?>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="sidelist">
                        <h5>Quick Links</h5>
                        <a href="<?= site_url('page/semicon') ?>"><i class="bi bi-cpu"></i> Semicon Services <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= site_url('page/embedded') ?>"><i class="bi bi-motherboard"></i> Embedded Services <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= site_url('team') ?>"><i class="bi bi-people"></i> Our Team <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= site_url('careers') ?>"><i class="bi bi-briefcase"></i> Career <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= site_url('quotation') ?>"><i class="bi bi-file-earmark-text"></i> Get a Quotation <i class="bi bi-chevron-right"></i></a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>

        <?php if ($rel_pos === 'bottom' && !empty($related_pages)): ?>
            <div class="mt-5 pt-4 border-top">
                <h4 class="mb-3">Related Pages</h4>
                <div class="row g-3">
                    <?php foreach ($related_pages as $rp): ?>
                        <div class="col-md-4">
                            <a href="<?= site_url('page/' . $rp->slug) ?>" class="d-block p-3 border rounded text-decoration-none">
                                <strong><?= html_escape($rp->title) ?></strong>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
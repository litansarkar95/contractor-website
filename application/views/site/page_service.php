<?php
$banner = !empty($page->banner_image)
    ? base_url($page->banner_image)
    : base_url('images/banner-semicon.jpg');

$why_img = !empty($gallery_images[0])
    ? base_url($gallery_images[0])
    : base_url('images/semicon-1.jpg');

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

<section class="off" id="offerings">
    <div class="shape ring" style="left: -60px; top: 40px"></div>
    <div class="container">
        <div class="sec-title">
            <div class="eyebrow">
                <i class="bi bi-text-left"></i> <?= html_escape($page->title) ?> <i class="bi bi-text-right"></i>
            </div>
            <h2><?= html_escape($page->content_title ?: $page->title) ?></h2>
        </div>

        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-5">
            <?php foreach ($page_cards as $card): ?>
                <div class="col">
                    <div class="ocard">
                        <div class="hex"><i class="bi <?= html_escape($card->icon ?: 'bi-check2-square') ?>"></i></div>
                        <h5><?= html_escape($card->title) ?></h5>
                        <p><?= html_escape($card->description) ?></p>
                        <?php
                        if($card->link_url){
                        ?>
                        <a href="<?= html_escape($card->link_url ?: '') ?>">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                        <?php
                        }?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section>
    <?php if (!empty($page_highlights)): ?>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-img sp">
                    <img src="<?= html_escape($why_img) ?>" alt="<?= html_escape($page->title) ?>" loading="lazy" />
                </div>
            </div>
            <div class="col-lg-6">
                <div class="eyebrow justify-content-start"><?= html_escape($page->category_name ?: '') ?> <i class="bi bi-text-left"></i></div>
                <h2 class="mb-3"><?= html_escape($page->content_title ?: $page->title) ?></h2>
                <?php if (!empty($page->content)): ?>
                    <div class="mb-3"><?= $page->content ?></div>
                <?php endif; ?>

                <?php if (!empty($page_highlights)): ?>
                    <ul class="tick">
                        <?php foreach ($page_highlights as $hl): ?>
                            <li>
                                <i class="bi <?= html_escape($hl->icon ?: 'bi-check-circle-fill') ?>"></i>
                                <?= html_escape($hl->point_text) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <a href="<?= site_url('quotation') ?>" class="btn btn-g">
                    Request a Quote <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
     <?php endif; ?>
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


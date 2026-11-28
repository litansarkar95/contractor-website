<?php if (!empty($doc)): ?>
    <?php
    $banner_url = !empty($doc->banner_image)
        ? (preg_match('/^(https?:\/\/|\/)/i', $doc->banner_image) ? $doc->banner_image : base_url($doc->banner_image))
        : base_url('images/banner-legal.jpg');
    ?>

    <section class="phead" style="background-image: url(<?= html_escape($banner_url) ?>)">
        <div class="container">
            <h1><?= html_escape($doc->title) ?></h1>
            <p><?= html_escape($doc->subtitle) ?></p>
            <nav class="crumb">
                <a href="<?= site_url() ?>">Home</a>
                <i class="bi bi-chevron-right"></i>
                <span><?= html_escape($doc->title) ?></span>
            </nav>
        </div>
    </section>

    <section class="legal">
        <div class="container">
            <div class="row g-4">
                <aside class="col-lg-3">
                    <div class="toc">
                        <h6>Contents</h6>
                        <?php foreach ($sections as $sec): ?>
                            <a href="#s<?= (int) $sec->section_number ?>">
                                <?= (int) $sec->section_number ?>. <?= html_escape($sec->heading) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <div class="col-lg-9 legal-c">
                    <p class="upd">
                        <i class="bi bi-calendar3"></i> Last updated: <?= date('d F Y', strtotime($doc->last_updated)) ?>
                    </p>

                    <?php foreach ($sections as $sec): ?>
                        <h3 id="s<?= (int) $sec->section_number ?>">
                            <span><?= (int) $sec->section_number ?>.</span><?= html_escape($sec->heading) ?>
                        </h3>

                        <?php if (!empty($sec->body_html)): ?>
                            <?= $sec->body_html ?>
                        <?php endif; ?>

                        <?php
                        $bullets = !empty($sec->bullet_points) ? json_decode($sec->bullet_points, true) : array();
                        if (!empty($bullets) && is_array($bullets)):
                        ?>
                            <ul class="tick">
                                <?php foreach ($bullets as $b): ?>
                                    <li><i class="bi bi-check-circle-fill"></i> <?= html_escape($b) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
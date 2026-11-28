<?php
$about_img = !empty($about->image_path) ? base_url($about->image_path) : base_url('images/about-1.jpg');
$ticks = !empty($about->tick_points) ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $about->tick_points))) : [];
?>

<!-- 1. Who We Are -->
<section>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-img sp">
                    <img src="<?= html_escape($about_img) ?>" alt="<?= html_escape($about->heading) ?>" loading="lazy" />
                </div>
            </div>
            <div class="col-lg-6">
                <div class="eyebrow justify-content-start">
                    <?= html_escape($about->eyebrow) ?> <i class="bi bi-text-left"></i>
                </div>
                <h2 class="mb-3"><?= html_escape($about->heading) ?></h2>
                <p><?= nl2br(html_escape($about->description)) ?></p>

                <?php if (!empty($ticks)): ?>
                    <ul class="tick">
                        <?php foreach ($ticks as $pt): ?>
                            <li><i class="bi bi-check-circle-fill"></i> <?= html_escape($pt) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($about->secondary_btn_text)): ?>
                    <a href="<?= site_url($about->secondary_btn_url ?: 'contact') ?>" class="btn btn-g">
                        <?= html_escape($about->secondary_btn_text) ?> <i class="bi bi-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- 2. Vision, Mission & Values -->
<?php if (!empty($foundation)): ?>
<section class="off">
    <div class="container">
        <div class="sec-title">
            <div class="eyebrow">
                <i class="bi bi-text-left"></i> <?= html_escape($about->foundation_eyebrow) ?> <i class="bi bi-text-right"></i>
            </div>
            <h2><?= html_escape($about->foundation_heading) ?></h2>
        </div>
        <div class="row g-4 row-cols-1 row-cols-md-3">
            <?php foreach ($foundation as $item): ?>
                <div class="col">
                    <div class="ocard">
                        <div class="hex"><i class="bi <?= html_escape($item->icon) ?>"></i></div>
                        <h5><?= html_escape($item->title) ?></h5>
                        <p><?= html_escape($item->description) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Our Expertise -->
<?php if (!empty($expertise)): ?>
<section>
    <div class="container">
        <div class="sec-title">
            <div class="eyebrow">
                <i class="bi bi-text-left"></i> <?= html_escape($about->expertise_eyebrow) ?> <i class="bi bi-text-right"></i>
            </div>
            <h2><?= html_escape($about->expertise_heading) ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach ($expertise as $exp): ?>
                <?php $chips = array_filter(array_map('trim', explode(',', (string) $exp->tech_chips))); ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="stk">
                        <h5><i class="bi <?= html_escape($exp->icon) ?>"></i> <?= html_escape($exp->category_title) ?></h5>
                        <?php foreach ($chips as $chip): ?>
                            <span class="chip"><?= html_escape($chip) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 4. How We Work -->
<?php if (!empty($process)): ?>
<section class="off">
    <div class="container">
        <div class="sec-title">
            <div class="eyebrow">
                <i class="bi bi-text-left"></i> <?= html_escape($about->process_eyebrow) ?> <i class="bi bi-text-right"></i>
            </div>
            <h2><?= html_escape($about->process_heading) ?></h2>
        </div>
        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
            <?php foreach ($process as $step): ?>
                <div class="col">
                    <div class="ocard">
                        <div class="hex"><i class="bi <?= html_escape($step->icon) ?>"></i></div>
                        <h5><?= html_escape($step->title) ?></h5>
                        <p><?= html_escape($step->description) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Our Business Journey -->
<?php if (!empty($stats)): ?>
<section class="jny" id="journey">
    <div class="container text-center">
        <h3><?= html_escape($about->journey_heading) ?></h3>
        <div class="row g-4 justify-content-center">
            <?php foreach ($stats as $st): ?>
                <div class="col-12 col-md-4">
                    <div class="jstat">
                        <h2 data-count="<?= (int) $st->count_to ?>"
                            <?= (int) $st->count_from > 0 ? 'data-from="' . (int) $st->count_from . '"' : '' ?>
                            <?= !empty($st->suffix) ? 'data-suf="' . html_escape($st->suffix) . '"' : '' ?>>
                            <?= (int) $st->count_to . html_escape($st->suffix) ?>
                        </h2>
                        <span><?= html_escape($st->label) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (!empty($about->journey_tagline)): ?>
            <p><?= html_escape($about->journey_tagline) ?></p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- 6. Why Choose Us Tabs -->
<?php if (!empty($tabs)): ?>
<section class="why" id="why" style="background: var(--g50)">
    <div class="container">
        <div class="sec-title">
            <div class="eyebrow">
                <i class="bi bi-text-left"></i> <?= html_escape($about->why_eyebrow) ?> <i class="bi bi-text-right"></i>
            </div>
            <h2><?= html_escape($about->why_heading) ?></h2>
            <?php if (!empty($about->why_subtitle)): ?>
                <p><?= html_escape($about->why_subtitle) ?></p>
            <?php endif; ?>
        </div>

        <ul class="nav nav-tabs mb-4">
            <?php foreach ($tabs as $idx => $tb): ?>
                <li>
                    <button class="nav-link <?= $idx === 0 ? 'active' : '' ?>"
                            data-bs-toggle="tab" data-bs-target="#whyTab<?= $idx + 1 ?>">
                        <?= html_escape($tb->tab_title) ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="tab-content">
            <?php foreach ($tabs as $idx => $tb): ?>
                <?php $t_img = !empty($tb->image_path) ? base_url($tb->image_path) : base_url('images/why-1.jpg'); ?>
                <div class="tab-pane fade <?= $idx === 0 ? 'show active' : '' ?>" id="whyTab<?= $idx + 1 ?>">
                    <div class="row align-items-center g-4">
                        <div class="col-md-6">
                            <img src="<?= html_escape($t_img) ?>" alt="<?= html_escape($tb->heading) ?>" />
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($tb->eyebrow)): ?>
                                <div class="eyebrow justify-content-start">
                                    <?= html_escape($tb->eyebrow) ?> <i class="bi bi-text-left"></i>
                                </div>
                            <?php endif; ?>
                            <h3><?= html_escape($tb->heading) ?></h3>
                            <p><?= nl2br(html_escape($tb->description)) ?></p>
                            <?php if (!empty($tb->btn_text)): ?>
                                <a href="<?= site_url($tb->btn_url ?: 'about') ?>" class="btn btn-g">
                                    <?= html_escape($tb->btn_text) ?> <i class="bi bi-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url(<?= base_url('assets/images/slide3.svg') ?>)">
    <div class="container">
        <h1>আমাদের কাজের ধরন</h1>
        <p>সড়ক থেকে সেতু, নির্মাণ থেকে রক্ষণাবেক্ষণ, সব এক ছাদের নিচে।</p>
        <div class="crumb"><a href="<?= site_url() ?>">হোম</a><span>/</span>কাজের ধরন</div>
    </div>
</section>

<?php if (!empty($services)): ?>
    <?php foreach ($services as $index => $srv): ?>
        <?php
        $is_soft      = ((int) $srv->bg_soft === 1);
        $is_img_right = ((int) $srv->img_right === 1);
        $delay        = ($index === 0) ? '' : ' data-delay="150"';
        $img_src      = !empty($srv->image)
            ? (preg_match('/^(https?:\/\/|\/)/i', $srv->image) ? $srv->image : base_url($srv->image))
            : '';
        $proj_link    = !empty($srv->project_link) ? $srv->project_link : 'projects.html';
        ?>
        <section id="<?= html_escape($srv->slug) ?>" class="svc-block<?= $is_soft ? ' bg-soft' : '' ?>">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6<?= $is_img_right ? ' order-lg-2' : '' ?> reveal">
                        <div class="svc-imgwrap">
                            <?php if ($img_src): ?>
                                <img class="svc-img" src="<?= html_escape($img_src) ?>" alt="<?= html_escape($srv->title) ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6 reveal"<?= $delay ?>>
                        <div class="service-ico mb-2" style="display:inline-grid;width:56px;height:56px;border-radius:14px;place-items:center;background:rgba(227,167,47,.15);color:var(--gold-dark);font-size:1.6rem">
                            <i class="bi <?= html_escape($srv->icon ?: 'bi-signpost-split') ?>"></i>
                        </div>
                        <h2 class="h2" style="font-size:clamp(1.5rem,3vw,2rem)"><?= html_escape($srv->title) ?></h2>
                        <p class="text-muted"><?= html_escape($srv->description) ?></p>
                        <?php if (!empty($srv->items)): ?>
                            <ul class="check mt-3 mb-4">
                                <?php foreach ($srv->items as $item): ?>
                                    <li><i class="bi bi-check-circle-fill"></i> <?= html_escape($item->title) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <a href="<?= html_escape($proj_link) ?>" class="btn btn-outline-navy">এই কাজের প্রজেক্ট দেখুন</a>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<section id="equipment" class="dark-sec">
    <div class="container">
        <div class="sec-head reveal ">
            <span class="eyebrow">নিজস্ব সক্ষমতা</span>
            <h2>আমাদের যন্ত্রপাতি</h2>
            <p>নিজস্ব যন্ত্রপাতি থাকায় কাজ সময়মতো ও মানসম্মতভাবে শেষ করা সম্ভব হয়।</p>
            <div class="bar"></div>
        </div>
        <div class="row g-3 equip-row">
            <?php if (!empty($equipment)): ?>
                <?php foreach ($equipment as $eq): ?>
                    <div class="col-6 col-md-4 col-lg-2 reveal">
                        <div class="eq">
                            <i class="bi <?= html_escape($eq->icon ?: 'bi-gear') ?>"></i>
                            <h6><?= html_escape($eq->name) ?></h6>
                            <p><?= html_escape($eq->work_type) ?></p>
                            <b><?= html_escape($eq->qty) ?></b>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="sec-head reveal ">
            <span class="eyebrow">আমাদের কর্মপদ্ধতি</span>
            <h2>কাজের প্রক্রিয়া</h2>
            <div class="bar"></div>
        </div>
        <div class="row g-4 process-light">
            <?php if (!empty($steps)): ?>
                <?php foreach ($steps as $st): ?>
                    <div class="col-sm-6 col-lg-3 reveal">
                        <div class="step">
                            <div class="n"><?= html_escape($st->step_no) ?></div>
                            <h5><?= html_escape($st->title) ?></h5>
                            <p><?= html_escape($st->description) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-8 reveal">
                <h3>আপনার প্রজেক্টের জন্য কোটেশন প্রয়োজন?</h3>
                <p>কাজের তথ্য জানান, আমরা দ্রুত যোগাযোগ করে বিস্তারিত কোটেশন দেব।</p>
            </div>
            <div class="col-lg-4 text-lg-end reveal" data-delay="150">
                <a href="<?= site_url('quotation') ?>" class="btn btn-navy"><i class="bi bi-file-earmark-text me-1"></i> কোটেশনের অনুরোধ করুন</a>
            </div>
        </div>
    </div>
</section>
<section class="hero-slider" id="home" aria-label="হিরো স্লাইডার">
    <div
        id="heroCarousel"
        class="carousel slide carousel-fade"
        data-bs-ride="carousel"
        data-bs-interval="6500"
        data-bs-pause="false"
    >
        <div class="carousel-indicators">
            <?php $i = 0; foreach ($hero_slides as $slide): ?>
                <?php $slide_num_bn = function_exists('bn_number') ? bn_number($i + 1) : ($i + 1); ?>
                <button
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide-to="<?= $i ?>"
                    class="<?= $i === 0 ? 'active' : '' ?>"
                    <?= $i === 0 ? 'aria-current="true"' : '' ?>
                    aria-label="স্লাইড <?= html_escape((string) $slide_num_bn) ?>"
                >
                    <i></i>
                </button>
            <?php $i++; endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php $i = 0; foreach ($hero_slides as $slide): ?>
                <?php
                $img_src      = base_url($slide->image_url);
                $img_alt      = !empty($slide->heading_hl) ? $slide->heading_hl : (!empty($slide->tag) ? $slide->tag : 'Hero Slide');
                $tag_icon     = trim((string) ($slide->tag_icon ?? ''));
                $btn_url      = !empty($slide->button_url) && $slide->button_url !== '#' ? site_url($slide->button_url) : '#';
                $sec_btn_text = trim((string) ($slide->secondary_button_text ?? ''));
                $sec_btn_url  = !empty($slide->secondary_button_url) && $slide->secondary_button_url !== '#' ? site_url($slide->secondary_button_url) : '#';
                ?>
                <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                    <img
                        src="<?= html_escape($img_src) ?>"
                        class="slide-img"
                        alt="<?= html_escape($img_alt) ?>"
                        <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                    />
                    <div class="slide-overlay"></div>
                    <div class="slide-caption">
                        <div class="container">
                            <?php if (!empty($slide->tag)): ?>
                                <span class="tag">
                                    <?php if ($tag_icon !== ''): ?>
                                        <i class="bi <?= html_escape($tag_icon) ?> me-1"></i>
                                    <?php endif; ?>
                                    <?= html_escape($slide->tag) ?>
                                </span>
                            <?php endif; ?>

                            <h1>
                                <?php if (!empty($slide->heading_before)): ?>
                                    <?= $slide->heading_before ?>
                                <?php endif; ?>
                                <?php if (!empty($slide->heading_hl)): ?>
                                    <span><?= html_escape($slide->heading_hl) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($slide->heading_after)): ?>
                                    <?= $slide->heading_after ?>
                                <?php endif; ?>
                            </h1>

                            <?php if (!empty($slide->description)): ?>
                                <p class="lead"><?= html_escape($slide->description) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($slide->button_text) || $sec_btn_text !== ''): ?>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php if (!empty($slide->button_text)): ?>
                                        <a href="<?= html_escape($btn_url) ?>" class="btn btn-gold"><?= html_escape($slide->button_text) ?></a>
                                    <?php endif; ?>
                                    <?php if ($sec_btn_text !== ''): ?>
                                        <a href="<?= html_escape($sec_btn_url) ?>" class="btn btn-outline-light-x"><?= html_escape($sec_btn_text) ?></a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php $i++; endforeach; ?>
        </div>

        <button
            class="hero-ctrl prev"
            type="button"
            data-bs-target="#heroCarousel"
            data-bs-slide="prev"
            aria-label="আগের"
        >
            <i class="bi bi-chevron-left"></i>
        </button>
        <button
            class="hero-ctrl next"
            type="button"
            data-bs-target="#heroCarousel"
            data-bs-slide="next"
            aria-label="পরের"
        >
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</section>
<?php if (!empty($stats)): ?>
    <?php
    $icons = [
        1 => 'bi-calendar-check',
        2 => 'bi-clipboard2-check',
        3 => 'bi-signpost-split',
        4 => 'bi-bounding-box-circles',
    ];
    ?>
    <section class="stats" aria-label="সংখ্যায় আমরা">
        <div class="container">
            <div class="stat-wrap reveal">
                <div class="row g-0">
                    <?php $serial = 1; foreach ($stats as $st): ?>
                        <div class="col-6 col-md-3 stat">
                            <i class="bi <?= $icons[$serial] ?? 'bi-check-circle' ?>"></i>
                            <h3>
                                <span class="count" data-to="<?= (int) $st->count_to ?>">০</span><span class="sfx"><?= html_escape($st->suffix) ?></span>
                            </h3>
                            <p><?= html_escape($st->label) ?></p>
                        </div>
                    <?php $serial++; endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if (!empty($about)): ?>
    <section id="about">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6 reveal">
            <div class="collage">
              <img
                class="c1"
                src="<?= $about->image_path?>"
                alt="<?= $about->heading ?>"
                loading="lazy" /><img
                class="c2"
                src="<?= $about->secondary_image ?>"
                alt="<?= $about->heading ?>"
                loading="lazy" />
              <!-- <div class="exp-badge"><b>১২+</b><span>বছরের অভিজ্ঞতা</span></div> -->
            </div>
          </div>
          <div class="col-lg-6 reveal" data-delay="150">
            <div class="sec-head text-start m-0 mb-3" style="max-width: none">
              <span class="eyebrow"><?= $about->eyebrow ?></span>
              <h2><?= $about->heading ?></h2>
            </div>
            <p class="text-muted">
         <?= nl2br(html_escape(trim((string) $about->description))) ?>
            </p>
           <?php if (!empty($tick_lines)): ?>
                        <ul class="check mt-3 mb-4">
                            <?php foreach ($tick_lines as $point): ?>
                                <li>
                                    <i class="bi bi-check-circle-fill"></i> <?= html_escape($point) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if ($about->secondary_btn_text !== ''): ?>
            <a href="<?= html_escape($about->secondary_btn_url) ?>" class="btn btn-gold"
              ><?= html_escape($about->secondary_btn_text) ?></a
            >
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>
        <section id="services" class="bg-soft">
            <div class="container">
                <div class="sec-head reveal">
                    <span class="eyebrow">আমাদের কাজের ক্ষেত্র</span>
                    <h2>আমরা যে কাজগুলো করি</h2>
                    <p>নির্মাণের প্রতিটি ধাপে দক্ষতা ও মানের নিশ্চয়তা।</p>
                    <div class="bar"></div>
                </div>
                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3 reveal">
                        <a class="service" href="services.html#road"
                            ><div class="ico"><i class="bi bi-signpost-split"></i></div>
                            <h5>রাস্তা নির্মাণ</h5>
                            <p>পিচঢালাই, আরসিসি, এইচবিবি ও মাটির রাস্তার নির্মাণ ও সংস্কার।</p></a
                        >
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="100">
                        <a class="service" href="services.html#bridge"
                            ><div class="ico"><i class="bi bi-bounding-box-circles"></i></div>
                            <h5>ব্রিজ ও সেতু নির্মাণ</h5>
                            <p>আরসিসি গার্ডার ব্রিজ ও ছোট-বড় সেতুর নির্মাণ।</p></a
                        >
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="200">
                        <a class="service" href="services.html#culvert"
                            ><div class="ico"><i class="bi bi-water"></i></div>
                            <h5>কালভার্ট ও ড্রেনেজ</h5>
                            <p>বক্স ও পাইপ কালভার্ট, পানি নিষ্কাশনের ড্রেন নির্মাণ।</p></a
                        >
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="300">
                        <a class="service" href="services.html#repair"
                            ><div class="ico"><i class="bi bi-tools"></i></div>
                            <h5>সংস্কার ও রক্ষণাবেক্ষণ</h5>
                            <p>পুরোনো রাস্তা, ব্রিজ ও অবকাঠামোর মেরামত ও উন্নয়ন।</p></a
                        >
                    </div>
                </div>
            </div>
        </section>

     <?php
if (!function_exists('en_to_bn_num')) {
    function en_to_bn_num($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($en, $bn, (string) $number);
    }
}
?>

<section id="projects">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">আমাদের পোর্টফোলিও</span>
            <h2>সম্পন্ন ও চলমান প্রজেক্ট</h2>
            <div class="bar"></div>
        </div>

        <div class="filter-btns reveal" role="group" aria-label="প্রজেক্ট ফিল্টার">
            <button type="button" data-filter="all" class="active">সব</button>
            <button type="button" data-filter="done">সম্পন্ন</button>
            <button type="button" data-filter="running">চলমান</button>
            <?php if (!empty($project_categories)): ?>
                <?php foreach ($project_categories as $cat): ?>
                    <button type="button" data-filter="<?= html_escape($cat->slug) ?>">
                        <?= html_escape($cat->name) ?>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="row g-4" id="projectGrid">
            <?php if (!empty($projects)): ?>
                <?php $delays = [0, 100, 200]; ?>
                <?php foreach ($projects as $idx => $p): ?>
                    <?php
                    $is_done   = ($p->status === 'done');
                    $cat_slug  = !empty($p->category_slug) ? $p->category_slug : 'other';
                    $tags      = trim($cat_slug . ' ' . $p->status);
                    $delay     = $delays[$idx % 3];
                    $details_url = site_url('project-details/' . $p->slug);

                    $img_src = base_url('images/g1.svg');
                    if (!empty($p->image)) {
                        $img_src = preg_match('/^(https?:\/\/|\/)/i', $p->image)
                            ? $p->image
                            : base_url($p->image);
                    }
                    ?>
                    <div class="col-sm-6 col-lg-4" data-tags="<?= html_escape($tags) ?>">
                        <article class="project reveal"<?= $delay > 0 ? ' data-delay="' . $delay . '"' : '' ?>>
                            <a class="thumb" href="<?= $details_url ?>" tabindex="-1" aria-hidden="true">
                                <?php if ($is_done): ?>
                                    <span class="badge-st st-done">সম্পন্ন</span>
                                <?php else: ?>
                                    <span class="badge-st st-run">চলমান</span>
                                <?php endif; ?>
                                <img src="<?= html_escape($img_src) ?>" alt="<?= html_escape($p->title) ?>" loading="lazy" />
                            </a>

                            <div class="body">
                                <h5><a href="<?= $details_url ?>"><?= html_escape($p->title) ?></a></h5>
                                <ul class="meta">
                                    <li>
                                        <i class="bi bi-building"></i><span>নিয়োগকারী: <strong><?= html_escape($p->client) ?></strong></span>
                                    </li>
                                    <li>
                                        <i class="bi bi-geo-alt"></i><span>স্থান: <strong><?= html_escape($p->location) ?></strong></span>
                                    </li>
                                    <li>
                                        <i class="bi bi-rulers"></i><span>পরিমাণ: <strong><?= html_escape($p->quantity) ?></strong></span>
                                    </li>
                                    <li>
                                        <i class="bi bi-cash-stack"></i><span>চুক্তি মূল্য: <strong><?= html_escape($p->contract_value) ?></strong></span>
                                    </li>
                                    <li>
                                        <i class="bi bi-calendar-check"></i><span>সময়কাল: <strong><?= html_escape($p->duration) ?></strong></span>
                                    </li>
                                </ul>

                                <?php if (!$is_done && $p->progress !== null): ?>
                                    <?php $prog = max(0, min(100, (int) $p->progress)); ?>
                                    <div class="prog">
                                        <div class="d-flex justify-content-between">
                                            <span>অগ্রগতি</span><b><?= en_to_bn_num($prog) ?>%</b>
                                        </div>
                                        <div class="pbar"><i style="--w: <?= $prog ?>%"></i></div>
                                    </div>
                                <?php endif; ?>

                                <a class="more" href="<?= $details_url ?>">
                                    বিস্তারিত দেখুন <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-4">
                    কোনো প্রজেক্ট পাওয়া যায়নি।
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5 reveal">
            <a href="<?= site_url('projects') ?>" class="btn btn-navy">
                সব প্রজেক্ট দেখুন <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

        <section id="process" class="dark-sec">
            <div class="container">
                <div class="sec-head reveal">
                    <span class="eyebrow">আমাদের কর্মপদ্ধতি</span>
                    <h2>কাজের প্রক্রিয়া</h2>
                    <p>টেন্ডার থেকে হস্তান্তর পর্যন্ত স্বচ্ছ ও সুশৃঙ্খল ধাপ।</p>
                    <div class="bar"></div>
                </div>
                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3 reveal">
                        <div class="step">
                            <div class="n">১</div>
                            <h5>পরিকল্পনা ও জরিপ</h5>
                            <p>নকশা, পরিমাণ ও সাইট জরিপ করে বাস্তবসম্মত পরিকল্পনা।</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="100">
                        <div class="step">
                            <div class="n">২</div>
                            <h5>সাইট প্রস্তুতি</h5>
                            <p>জনবল, যন্ত্রপাতি ও উপকরণ সময়মতো মজুদ ও মোতায়েন।</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="200">
                        <div class="step">
                            <div class="n">৩</div>
                            <h5>নির্মাণ ও মান নিয়ন্ত্রণ</h5>
                            <p>প্রকৌশলীর তত্ত্বাবধানে প্রতিটি ধাপে পরীক্ষা ও যাচাই।</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 reveal" data-delay="300">
                        <div class="step">
                            <div class="n">৪</div>
                            <h5>হস্তান্তর ও দায়বদ্ধতা</h5>
                            <p>সময়মতো হস্তান্তর এবং পরবর্তী রক্ষণাবেক্ষণের দায়িত্ব।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
  <?php if (!empty($photos)): ?>
        <section id="gallery-preview">
            <div class="container">
                <div class="sec-head reveal">
                    <span class="eyebrow">গ্যালারি</span>
                    <h2>আমাদের কাজের কিছু ছবি</h2>
                    <div class="bar"></div>
                </div>
                <div class="row g-3">
                       <?php $idx = 1; foreach ($photos as $p): ?>
                    <div class="col-6 col-lg-4 reveal">
                        <a class="g-tile" href="gallery.html"
                            ><img src="<?= $p->image_path ?>" alt="<?= $p->title ?>" loading="lazy" /><span class="cap"
                                ><b><?= $p->title ?></b>
                                <!-- <small>রাজশাহী</small> -->
                                </span
                            ></a
                        >
                    </div>
                     <?php $idx++; endforeach; ?>
                   
                </div>
                <div class="text-center mt-4 reveal">
                    <a href="<?= base_url() ?>gallery" class="btn btn-gold">পুরো গ্যালারি দেখুন</a>
                </div>
            </div>
        </section>
    <?php endif; ?>
        <section class="cta-band">
            <div class="container">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8 reveal">
                        <h3>আপনার প্রজেক্টের জন্য কোটেশন প্রয়োজন?</h3>
                        <p>কাজের তথ্য জানান, আমরা দ্রুত যোগাযোগ করে বিস্তারিত কোটেশন দেব।</p>
                    </div>
                    <div class="col-lg-4 text-lg-end reveal" data-delay="150">
                        <a href="quotation.html" class="btn btn-navy"
                            ><i class="bi bi-file-earmark-text me-1"></i> কোটেশনের অনুরোধ করুন</a
                        >
                    </div>
                </div>
            </div>
        </section>

        <section id="why" class="bg-soft">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5 reveal">
                        <div class="sec-head text-start m-0" style="max-width: none">
                            <span class="eyebrow">কেন আমাদের বেছে নেবেন</span>
                            <h2>বিশ্বাস ও গুণগত মানই আমাদের পরিচয়</h2>
                            <p>প্রতিটি প্রজেক্টে আমরা যে বিষয়গুলোকে সর্বোচ্চ গুরুত্ব দিই।</p>
                            <a href="contact.html" class="btn btn-gold mt-2">আলোচনা শুরু করুন</a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="why reveal">
                            <div class="num">১</div>
                            <div>
                                <h5>মানসম্মত উপকরণ</h5>
                                <p>সিমেন্ট, রড, খোয়া ও বিটুমিন—সবই পরীক্ষিত ও স্পেসিফিকেশন অনুযায়ী।</p>
                            </div>
                        </div>
                        <div class="why reveal">
                            <div class="num">২</div>
                            <div>
                                <h5>সময়মতো হস্তান্তর</h5>
                                <p>পরিকল্পিত কর্মসূচি অনুযায়ী কাজ শেষ করে নির্ধারিত সময়ে বুঝিয়ে দেওয়া।</p>
                            </div>
                        </div>
                        <div class="why reveal">
                            <div class="num">৩</div>
                            <div>
                                <h5>দক্ষ প্রকৌশল তদারকি</h5>
                                <p>অভিজ্ঞ প্রকৌশলীর সরাসরি তত্ত্বাবধানে প্রতিটি ধাপের মান যাচাই।</p>
                            </div>
                        </div>
                        <div class="why reveal">
                            <div class="num">৪</div>
                            <div>
                                <h5>স্বচ্ছতা ও দায়বদ্ধতা</h5>
                                <p>কাজের তথ্য উন্মুক্ত এবং কাজ শেষের পরেও দায়িত্ব পালন।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="docs">
            <div class="container">
                <!-- <div class="sec-head reveal">
                    <span class="eyebrow">বৈধতা ও পরিচিতি</span>
                    <h2>লাইসেন্স, নিবন্ধন ও ক্লায়েন্ট</h2>
                    <div class="bar"></div>
                </div> -->
                <!-- <div class="row g-3 mb-5">
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="cert reveal">
                            <div class="ico"><i class="bi bi-file-earmark-text"></i></div>
                            <h5>ট্রেড লাইসেন্স</h5>
                            <dl>
                                <div>
                                    <dt>নম্বর</dt>
                                    <dd>XXXXXXXX</dd>
                                </div>
                                <div>
                                    <dt>ইস্যুকারী</dt>
                                    <dd>সিটি কর্পোরেশন / পৌরসভা</dd>
                                </div>
                                <div>
                                    <dt>মেয়াদ</dt>
                                    <dd>জুন ২০২৭ পর্যন্ত</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="cert reveal" data-delay="100">
                            <div class="ico"><i class="bi bi-receipt"></i></div>
                            <h5>টিআইএন সনদ</h5>
                            <dl>
                                <div>
                                    <dt>নম্বর</dt>
                                    <dd>XXXXXXXX</dd>
                                </div>
                                <div>
                                    <dt>ইস্যুকারী</dt>
                                    <dd>জাতীয় রাজস্ব বোর্ড (এনবিআর)</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="cert reveal" data-delay="200">
                            <div class="ico"><i class="bi bi-percent"></i></div>
                            <h5>ভ্যাট নিবন্ধন (BIN)</h5>
                            <dl>
                                <div>
                                    <dt>নম্বর</dt>
                                    <dd>XXXXXXXX</dd>
                                </div>
                                <div>
                                    <dt>ইস্যুকারী</dt>
                                    <dd>জাতীয় রাজস্ব বোর্ড (এনবিআর)</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="cert reveal" data-delay="300">
                            <div class="ico"><i class="bi bi-pc-display"></i></div>
                            <h5>ই-জিপি নিবন্ধন</h5>
                            <dl>
                                <div>
                                    <dt>নম্বর</dt>
                                    <dd>XXXXXXXX</dd>
                                </div>
                                <div>
                                    <dt>ইস্যুকারী</dt>
                                    <dd>ই-জিপি পোর্টাল</dd>
                                </div>
                                <div>
                                    <dt>মেয়াদ</dt>
                                    <dd>জুন ২০২৭ পর্যন্ত</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div> -->
                <div class="text-center mb-3 reveal"><h5>যাদের সাথে কাজ করেছি</h5></div>
                <div class="marquee reveal" aria-label="আমাদের ক্লায়েন্ট">
                    <div class="marquee-track">
                         <?php foreach ($clients as $c){ ?>
                        <span class="client-chip"><?= html_escape($c->name) ?></span
                        >
                           <?php } ?>
                      
                    </div>
                </div>
                <!-- <div class="text-center mt-4 reveal">
                    <a href="certificates.html" class="btn btn-outline-navy">সব সনদ দেখুন</a>
                </div> -->
            </div>
        </section>

        <section id="contact" class="contact">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5 reveal">
                        <span style="color: var(--gold-2); font-weight: 600">যোগাযোগ</span>
                        <h2 class="mt-1 mb-3">আপনার প্রজেক্ট নিয়ে কথা বলুন</h2>
                        <p style="color: rgba(255, 255, 255, 0.75)" class="mb-4">
                            টেন্ডার, কাজের তথ্য বা সহযোগিতার জন্য সরাসরি যোগাযোগ করুন।
                        </p>
                        <div class="c-item">
                            <div class="ico"><i class="bi bi-telephone"></i></div>
                            <div><small>ফোন</small><a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></div>
                        </div>
                        <div class="c-item">
                            <div class="ico"><i class="bi bi-envelope"></i></div>
                            <div><small>ইমেইল</small><a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a></div>
                        </div>
                        <div class="c-item">
                            <div class="ico"><i class="bi bi-geo-alt"></i></div>
                            <div><small>ঠিকানা</small><span><?= $site['address'] ?></span></div>
                        </div>
                        <div class="c-item">
                            <div class="ico"><i class="bi bi-clock"></i></div>
                            <div><small>অফিস সময়</small><span><?= $site['office_hours'] ?></span></div>
                        </div>
                    </div>
                    <div class="col-lg-7 reveal" data-delay="150">
                        <div class="form-box">
                            <h5 class="mb-3">বার্তা পাঠান</h5>
                            <form data-wa="8801XXXXXXXXX" data-title="ওয়েবসাইট থেকে নতুন বার্তা">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="hName">আপনার নাম *</label
                                        ><input
                                            type="text"
                                            id="hName"
                                            name="name"
                                            data-label="নাম"
                                            class="form-control"
                                            autocomplete="name"
                                            required
                                        />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="hPhone">মোবাইল নম্বর *</label
                                        ><input
                                            type="tel"
                                            id="hPhone"
                                            name="phone"
                                            data-label="মোবাইল"
                                            class="form-control"
                                            autocomplete="tel"
                                            inputmode="tel"
                                            required
                                        />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="hMsg">বার্তা *</label
                                        ><textarea
                                            id="hMsg"
                                            name="message"
                                            data-label="বার্তা"
                                            class="form-control"
                                            rows="4"
                                            required
                                        ></textarea>
                                    </div>
                                    <div class="col-12 d-grid d-sm-flex gap-2">
                                        <button type="submit" class="btn btn-gold">
                                            <i class="bi bi-whatsapp me-1"></i> WhatsApp-এ পাঠান
                                        </button>
                                        <button type="button" class="btn btn-outline-navy" data-mail="info@example.com">
                                            <i class="bi bi-envelope me-1"></i> ইমেইলে পাঠান
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
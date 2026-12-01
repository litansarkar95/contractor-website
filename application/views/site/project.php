
<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url(<?= base_url() ?>assets/images/slide1.svg)">
  <div class="container">
    <h1>আমাদের প্রজেক্ট</h1>

    <div class="crumb"><a href="">হোম</a><span>/</span>প্রজেক্ট</div>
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

     
    </div>
</section>

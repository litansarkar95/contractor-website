<?php
if (!function_exists('en_to_bn_num')) {
    function en_to_bn_num($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($en, $bn, (string) $number);
    }
}

$resolve_asset = function ($path, $fallback = '') {
    $path = trim((string) $path);
    if ($path === '') {
        return $fallback !== '' ? base_url($fallback) : '';
    }
    if (preg_match('/^(https?:\/\/|\/)/i', $path)) {
        return $path;
    }
    return base_url($path);
};

$is_done     = ($project->status === 'done');
$status_text = $is_done ? 'সম্পন্ন' : 'চলমান';

$hero_img = $resolve_asset($project->image ?? '', 'images/slide2.svg');
$main_img = $resolve_asset($project->image ?? '', 'images/g2.svg');

$short_desc = !empty($project->short_description)
    ? $project->short_description
    : ($project->location . '-এ ' . $project->client . '-এর আওতায় ' . $status_text . ' প্রকল্প।');

$full_desc = !empty($project->description)
    ? $project->description
    : '<p class="text-muted reveal">' . html_escape($short_desc) . ' নির্ধারিত নকশা ও স্পেসিফিকেশন অনুযায়ী নির্মাণ সামগ্রীর মান পরীক্ষা করে কাজ সম্পন্ন/পরিচালনা করা হচ্ছে।</p>';


$milestones = [];
if (!empty($project->milestones)) {
    foreach (preg_split('/\r\n|\r|\n/', $project->milestones) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = explode('|', $line, 2);
        $milestones[] = [
            'title' => trim($parts[0]),
            'date'  => isset($parts[1]) ? trim($parts[1]) : '',
        ];
    }
}

if (empty($milestones)) {
    $milestones = [
        ['title' => 'কার্যাদেশ ও সাইট হস্তান্তর', 'date' => !empty($project->start_date) ? $project->start_date : '—'],
        ['title' => 'মূল নির্মাণ কাজ ও মান নিয়ন্ত্রণ', 'date' => $is_done ? (!empty($project->end_date) ? $project->end_date : 'সম্পন্ন') : 'চলমান'],
    ];
}

// অগ্রগতি (%)
if ($is_done) {
    $prog = 100;
} else {
    $prog = ($project->progress !== null && $project->progress !== '')
        ? max(0, min(100, (int) $project->progress))
        : 0;
}

$tender_id   = !empty($project->tender_id) ? $project->tender_id : '—';
$contract_no = !empty($project->contract_no) ? $project->contract_no : '—';
$start_label = !empty($project->start_date) ? $project->start_date : '—';
$end_label   = !empty($project->end_date) ? $project->end_date : ($is_done ? 'সম্পন্ন' : 'চলমান');
?>

<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url('<?= html_escape($hero_img) ?>')">
    <div class="container">
        <h1><?= html_escape($project->title) ?></h1>
        <p><?= html_escape($short_desc) ?></p>
        <div class="crumb">
            <a href="<?= base_url() ?>">হোম</a>
            <span>/</span>
            <a href="<?= site_url('projects') ?>">প্রজেক্ট</a>
            <span>/</span>বিস্তারিত
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <img class="big-img reveal" src="<?= html_escape($main_img) ?>" alt="<?= html_escape($project->title) ?>">

                <h3 class="mt-4 mb-2 reveal">প্রজেক্ট সম্পর্কে</h3>
                <div class="reveal">
                    <?= $full_desc ?>
                </div>

                <h3 class="mt-4 mb-3 reveal">কাজের ধাপসমূহ</h3>
                <ul class="mile reveal">
                    <?php foreach ($milestones as $m): ?>
                        <li>
                            <b><?= html_escape($m['title']) ?></b>
                            <span><?= html_escape($m['date']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="col-lg-4">
                <aside class="fact-card reveal" aria-label="প্রজেক্টের তথ্য">
                    <h5 class="mb-2">প্রজেক্টের তথ্য</h5>
                    <div class="fact-row"><span>অবস্থা</span><b><?= html_escape($status_text) ?></b></div>
                    <div class="fact-row"><span>নিয়োগকারী</span><b><?= html_escape($project->client) ?></b></div>
                    <div class="fact-row"><span>স্থান</span><b><?= html_escape($project->location) ?></b></div>
                    <div class="fact-row"><span>টেন্ডার আইডি</span><b><?= html_escape($tender_id) ?></b></div>
                    <div class="fact-row"><span>চুক্তি নম্বর</span><b><?= html_escape($contract_no) ?></b></div>
                    <div class="fact-row"><span>চুক্তি মূল্য</span><b><?= html_escape($project->contract_value) ?></b></div>
                    <div class="fact-row"><span>পরিমাণ</span><b><?= html_escape($project->quantity) ?></b></div>
                    <div class="fact-row"><span>শুরু</span><b><?= html_escape($start_label) ?></b></div>
                    <div class="fact-row"><span>সমাপ্তি</span><b><?= html_escape($end_label) ?></b></div>

                    <div class="prog mt-3">
                        <div class="d-flex justify-content-between">
                            <span>অগ্রগতি</span><b><?= en_to_bn_num($prog) ?>%</b>
                        </div>
                        <div class="pbar"><i style="--w:<?= $prog ?>%"></i></div>
                    </div>

                    <a href="<?= site_url('quotation') ?>" class="btn btn-gold w-100 mt-4">এমন কাজের কোটেশন নিন</a>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($related_projects)): ?>
    <section class="bg-soft">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow">আরও দেখুন</span>
                <h2>অন্যান্য প্রজেক্ট</h2>
                <div class="bar"></div>
            </div>

            <div class="row g-4">
                <?php $delays = [0, 100, 200]; ?>
                <?php foreach ($related_projects as $idx => $rel): ?>
                    <?php
                    $rel_done     = ($rel->status === 'done');
                    $rel_cat_slug = !empty($rel->category_slug) ? $rel->category_slug : 'other';
                    $rel_tags     = trim($rel_cat_slug . ' ' . $rel->status);
                    $rel_delay    = $delays[$idx % 3];
                    $rel_url      = site_url('project-details/' . $rel->slug);
                    $rel_img      = $resolve_asset($rel->image ?? '', 'images/g1.svg');
                    $rel_prog     = ($rel->progress !== null && $rel->progress !== '')
                        ? max(0, min(100, (int) $rel->progress))
                        : 0;
                    ?>
                    <div class="col-sm-6 col-lg-4" data-tags="<?= html_escape($rel_tags) ?>">
                        <article class="project reveal"<?= $rel_delay > 0 ? ' data-delay="' . $rel_delay . '"' : '' ?>>
                            <a class="thumb" href="<?= $rel_url ?>" tabindex="-1" aria-hidden="true">
                                <?php if ($rel_done): ?>
                                    <span class="badge-st st-done">সম্পন্ন</span>
                                <?php else: ?>
                                    <span class="badge-st st-run">চলমান</span>
                                <?php endif; ?>
                                <img src="<?= html_escape($rel_img) ?>" alt="<?= html_escape($rel->title) ?>" loading="lazy">
                            </a>

                            <div class="body">
                                <h5><a href="<?= $rel_url ?>"><?= html_escape($rel->title) ?></a></h5>
                                <ul class="meta">
                                    <li><i class="bi bi-building"></i><span>নিয়োগকারী: <strong><?= html_escape($rel->client) ?></strong></span></li>
                                    <li><i class="bi bi-geo-alt"></i><span>স্থান: <strong><?= html_escape($rel->location) ?></strong></span></li>
                                    <li><i class="bi bi-rulers"></i><span>পরিমাণ: <strong><?= html_escape($rel->quantity) ?></strong></span></li>
                                    <li><i class="bi bi-cash-stack"></i><span>চুক্তি মূল্য: <strong><?= html_escape($rel->contract_value) ?></strong></span></li>
                                    <li><i class="bi bi-calendar-check"></i><span>সময়কাল: <strong><?= html_escape($rel->duration) ?></strong></span></li>
                                </ul>

                                <?php if (!$rel_done): ?>
                                    <div class="prog">
                                        <div class="d-flex justify-content-between">
                                            <span>অগ্রগতি</span><b><?= en_to_bn_num($rel_prog) ?>%</b>
                                        </div>
                                        <div class="pbar"><i style="--w:<?= $rel_prog ?>%"></i></div>
                                    </div>
                                <?php endif; ?>

                                <a class="more" href="<?= $rel_url ?>">
                                    বিস্তারিত দেখুন <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
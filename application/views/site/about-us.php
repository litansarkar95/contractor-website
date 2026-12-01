<?php
if (!function_exists('en_to_bn_num')) {
    function en_to_bn_num($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($en, $bn, (string) $number);
    }
}

$resolve_img = function ($path, $fallback) {
    $path = trim((string) $path);
    if ($path === '') {
        return base_url($fallback);
    }
    if (preg_match('/^(https?:\/\/|\/)/i', $path)) {
        return $path;
    }
    return base_url($path);
};

$eyebrow     = !empty($about->eyebrow) ? $about->eyebrow : '';
$heading     = !empty($about->heading) ? $about->heading : '';
$description = !empty($about->description)
    ? $about->description
    : ' ';

$about_img   = $resolve_img($about->image_path ?? '', 'images/g3.svg');
$secondary_img = base_url('images/g5.svg');
$hero_bg_img   = base_url('images/slide2.svg');

$tick_points = [];
if (!empty($about->tick_points)) {
    foreach (preg_split('/\r\n|\r|\n/', $about->tick_points) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $tick_points[] = $line;
        }
    }
}

$exp_years = '১২+';
if (!empty($stats)) {
    foreach ($stats as $st) {
        if (strpos((string) $st->label, 'অভিজ্ঞতা') !== false) {
            $exp_years = en_to_bn_num($st->count_to) . ($st->suffix ?? '');
            break;
        }
    }
}

$delays = [0, 100, 200, 300];
?>

<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url('<?= html_escape($hero_bg_img) ?>')">
    <div class="container">
        <h1><?= html_escape($eyebrow) ?></h1>
        <p>অভিজ্ঞতা, সততা ও গুণগত মানের ওপর গড়ে ওঠা একটি নির্মাণ প্রতিষ্ঠান।</p>
        <div class="crumb"><a href="<?= base_url() ?>">হোম</a><span>/</span><?= html_escape($eyebrow) ?></div>
    </div>
</section>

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
                    
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

<?php if (!empty($foundation_cards)): ?>
    <section class="bg-soft">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($foundation_cards as $idx => $card): ?>
                    <?php $delay = $delays[$idx % count($delays)]; ?>
                    <div class="col-md-4 reveal"<?= $delay > 0 ? ' data-delay="' . $delay . '"' : '' ?>>
                        <div class="vm">
                            <div class="ico"><i class="bi <?= html_escape($card->icon ?: 'bi-eye') ?>"></i></div>
                            <h4><?= html_escape($card->title) ?></h4>
                            <p><?= html_escape($card->description) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($stats)): ?>
    <!-- <section class="dark-sec stat-dark" style="padding:64px 0">
        <div class="container">
            <div class="row g-0">
                <?php
                $stat_icons = ['bi-calendar-check', 'bi-clipboard2-check', 'bi-people', 'bi-truck'];
                foreach ($stats as $idx => $st):
                    $icon = $stat_icons[$idx % count($stat_icons)];
                ?>
                    <div class="col-6 col-md-3 stat">
                        <i class="bi <?= html_escape($icon) ?>"></i>
                        <h3>
                            <span class="count" data-to="<?= (int) $st->count_to ?>">০</span>
                            <?php if (!empty($st->suffix)): ?>
                                <span class="sfx"><?= html_escape($st->suffix) ?></span>
                            <?php endif; ?>
                        </h3>
                        <p><?= html_escape($st->label) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section> -->
<?php endif; ?>

<?php if (!empty($journey_items)): ?>
    <section id="journey">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow">আমাদের যাত্রা</span>
                <h2><?= html_escape($about->journey_heading ?? 'যেভাবে এগিয়েছি') ?></h2>
                <div class="bar"></div>
            </div>
            <div class="timeline">
                <?php foreach ($journey_items as $item): ?>
                    <div class="tl-item reveal">
                        <span class="tl-year"><?= en_to_bn_num((int) $item->count_to) ?> <?= html_escape($item->suffix) ?></span>
                        <h5></h5>
                        <p><?= html_escape($item->label) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($team_members)): ?>
    <section id="team" class="bg-soft">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow">ব্যবস্থাপনা</span>
                <h2>আমাদের নেতৃত্ব</h2>
                <p>অভিজ্ঞ ব্যবস্থাপনা দল যারা প্রতিটি প্রজেক্ট তদারক করেন।</p>
                <div class="bar"></div>
            </div>
            <div class="row g-4 justify-content-center">
                <?php foreach ($team_members as $idx => $member): ?>
                    <?php
                    $delay = $delays[$idx % count($delays)];
                    $has_avatar = !empty($member->avatar_path);
                    $avatar_url = $has_avatar ? $resolve_img($member->avatar_path, '') : '';
                    ?>
                    <div class="col-sm-6 col-lg-4 reveal"<?= $delay > 0 ? ' data-delay="' . $delay . '"' : '' ?>>
                        <div class="team">
                            <div class="av">
                                <?php if ($has_avatar && $avatar_url !== ''): ?>
                                    <img src="<?= html_escape($avatar_url) ?>" alt="<?= html_escape($member->full_name) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                <?php else: ?>
                                    <i class="bi bi-person"></i>
                                <?php endif; ?>
                            </div>
                            <h5><?= html_escape($member->full_name) ?></h5>
                            <?php if (!empty($member->designation)): ?>
                                <span><?= html_escape($member->designation) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($member->bio)): ?>
                                <p><?= html_escape($member->bio) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($process_cards)): ?>
    <section class="dark-sec">
        <div class="container">
            <div class="sec-head reveal">
                <span class="eyebrow"><?= html_escape($about->process_eyebrow ?? 'গুণগত মান') ?></span>
                <h2><?= html_escape($about->process_heading ?? 'কাজের মান নিশ্চিত করার ধাপ') ?></h2>
                <div class="bar"></div>
            </div>
            <div class="row g-4">
                <?php foreach ($process_cards as $idx => $p_card): ?>
                    <?php $delay = $delays[$idx % count($delays)]; ?>
                    <div class="col-sm-6 col-lg-3 reveal"<?= $delay > 0 ? ' data-delay="' . $delay . '"' : '' ?>>
                        <div class="step">
                            <div class="n"><i class="bi <?= html_escape($p_card->icon ?: 'bi-clipboard2-pulse') ?>"></i></div>
                            <h5><?= html_escape($p_card->title) ?></h5>
                            <p><?= html_escape($p_card->description) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section>
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal">
                <div class="sec-head text-start m-0" style="max-width:none">
                    <span class="eyebrow">কেন আমরা</span>
                    <h2>বিশ্বাস ও গুণগত মানই আমাদের পরিচয়</h2>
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
<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url(<?= base_url('assets/images/slide3.svg') ?>)">
  <div class="container">
    <h1>গ্যালারি</h1>
    <p>আমাদের কাজের কিছু ছবি।</p>
    <div class="crumb"><a href="<?= site_url() ?>">হোম</a><span>/</span>গ্যালারি</div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row g-3" data-lightbox-group>
      <?php if (!empty($gallery_items)): ?>
        <?php foreach ($gallery_items as $idx => $item): ?>
          <?php
          $img_src = !empty($item->image_path)
              ? (preg_match('/^(https?:\/\/|\/)/i', $item->image_path) ? $item->image_path : base_url($item->image_path))
              : '';
          $delay = ($idx % 3 === 1) ? ' data-delay="100"' : (($idx % 3 === 2) ? ' data-delay="200"' : '');
          ?>
          <?php if ($img_src): ?>
            <div class="col-6 col-md-4">
              <a class="g-tile reveal"<?= $delay ?> href="<?= html_escape($img_src) ?>" data-lightbox data-title="<?= html_escape($item->title) ?>" aria-label="<?= html_escape($item->title) ?> — বড় করে দেখুন">
                <img src="<?= html_escape($img_src) ?>" alt="<?= html_escape($item->title) ?>" loading="lazy">
                <span class="zoom"><i class="bi bi-zoom-in"></i></span>
                <span class="cap"><b><?= html_escape($item->title) ?></b></span>
              </a>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted py-4">কোনো ছবি পাওয়া যায়নি।</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <div class="row align-items-center g-3">
      <div class="col-lg-8 reveal"><h3>আপনার জন্যও এমন কাজ করতে চাই</h3><p>কোটেশনের জন্য আজই যোগাযোগ করুন।</p></div>
      <div class="col-lg-4 text-lg-end reveal" data-delay="150"><a href="<?= site_url('quotation') ?>" class="btn btn-navy"><i class="bi bi-file-earmark-text me-1"></i> কোটেশনের অনুরোধ করুন</a></div>
    </div>
  </div>
</section>

<div class="modal fade" id="lightbox" tabindex="-1" aria-hidden="true" aria-label="ছবি">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <button type="button" class="menu-close lb-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></button>
      <button type="button" class="lb-nav p" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></button>
      <button type="button" class="lb-nav n" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></button>
      <img src="" alt="">
      <div class="lb-bar"><b class="lb-title"></b><small class="lb-meta"></small></div>
    </div>
  </div>
</div>
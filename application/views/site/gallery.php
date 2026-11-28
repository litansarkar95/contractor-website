 <section class="phead" style="background-image: url(<?= base_url() ?>assets/images/banner-gallery.jpg)">
            <div class="container">
                <h1>Photo Gallery</h1>
                <p>Moments from our workplace and events</p>
                <nav class="crumb">
                    <a href="<?= base_url(); ?>">Home</a> <i class="bi bi-chevron-right"></i> <span>Gallery</span>
                </nav>
            </div>
        </section>
      <section id="gal" class="py-5">
    <div class="container">
        <!-- Thumbnails (click to open #g1, #g2, ...) -->
        <div class="row g-3">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach ($gallery_items as $index => $row): ?>
                    <div class="col-6 col-md-4">
                        <a href="#g<?= $index + 1 ?>" class="d-block gallery-thumb">
                            <img
                                src="<?= base_url(html_escape($row->image_path)) ?>"
                                alt="<?= html_escape($row->title) ?>"
                                class="img-fluid rounded"
                            />
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No gallery images available.</p>
            <?php endif; ?>
        </div>

        <!-- Lightboxes -->
        <?php if (!empty($gallery_items)): ?>
            <?php
            $total = count($gallery_items);
            foreach ($gallery_items as $index => $row):
                $current_num = $index + 1;
                $prev_num    = ($index === 0) ? $total : $index;
                $next_num    = ($index === $total - 1) ? 1 : $index + 2;
            ?>
                <div class="lb" id="g<?= $current_num ?>">
                    <a class="bg" href="#gal" aria-label="Close"></a>
                    <img
                        src="<?= base_url(html_escape($row->image_path)) ?>"
                        alt="<?= html_escape($row->title) ?>"
                    />
                    <a class="x" href="#gal" aria-label="Close"><i class="bi bi-x-lg"></i></a>
                    <a class="pv" href="#g<?= $prev_num ?>" aria-label="Previous"><i class="bi bi-chevron-left"></i></a>
                    <a class="nx" href="#g<?= $next_num ?>" aria-label="Next"><i class="bi bi-chevron-right"></i></a>
                    <span class="cnt"><?= $current_num ?> / <?= $total ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
      
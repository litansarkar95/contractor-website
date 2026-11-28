<section class="faq">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                      <h2>Frequently Asked Questions</h2>
                <div class="faq-search">
                    <i class="bi bi-search"></i>
                    <input
                        id="faqQ"
                        type="search"
                        class="form-control"
                        placeholder="Search your question..."
                        aria-label="Search FAQ"
                    />
                </div>
       
                <div id="faqList">
                    <?php if (!empty($faqs)): ?>
                        <?php foreach ($faqs as $idx => $faq): ?>
                            <?php $collapse_id = 'f' . (int) ($faq->id ?: ($idx + 1)); ?>
                            <div class="faq-item">
                                <h3 class="faq-q">
                                    <button
                                        class="faq-btn collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#<?= $collapse_id ?>"
                                        aria-expanded="false"
                                        aria-controls="<?= $collapse_id ?>"
                                    >
                                        <span><?= html_escape($faq->question) ?></span>
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </h3>
                                <div id="<?= $collapse_id ?>" class="collapse">
                                    <div class="faq-a">
                                        <?= nl2br(html_escape($faq->answer)) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div id="faqNone" class="faq-none" hidden>
                    <i class="bi bi-emoji-neutral"></i> No matching question found. Please
                    <a href="<?= site_url('contact') ?>">contact us</a>.
                </div>

                <div class="faq-help">
                    <div>
                        <h4>Still have questions?</h4>
                        <p class="mb-0">Our team is happy to help you.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= site_url('contact') ?>" class="btn btn-mint">Contact Us</a>
                        <a href="<?= site_url('quotation') ?>" class="btn btn-outline-light">Get a Quotation</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const input = document.getElementById('faqQ');
    const items = Array.from(document.querySelectorAll('#faqList .faq-item'));
    const noneBox = document.getElementById('faqNone');

    if (!input || !items.length) return;

    input.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        let visibleCount = 0;

        items.forEach(function (item) {
            const text = item.textContent.toLowerCase();
            const match = !q || text.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        if (noneBox) {
            noneBox.hidden = visibleCount > 0;
        }
    });
})();
</script>
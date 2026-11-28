<section class="phead" style="background-image: url('<?= base_url('images/banner-quotation.jpg') ?>')">
    <div class="container">
        <h1>Request a Quotation</h1>
        <p>Tell us what you need — we will respond within 24 hours</p>
        <nav class="crumb">
            <a href="<?= base_url() ?>">Home</a> <i class="bi bi-chevron-right"></i> <span>Quotation</span>
        </nav>
    </div>
</section>

<section>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <form id="quotationForm" class="fcard" data-subject="Quotation Request" action="<?= site_url('quotation/submit_ajax') ?>" method="post">
                    <?php if ($this->config->item('csrf_protection')): ?>
                        <input type="hidden" id="csrfTokenField" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <?php endif; ?>

                    <div id="quoteAlert" class="alert d-none mb-3" role="alert"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input class="form-control" type="text" name="full_name" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input class="form-control" type="email" name="email" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input class="form-control" type="tel" name="phone" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input class="form-control" type="text" name="company_name" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service *</label>
                            <select class="form-select" name="service_type" required>
                                <option value="">Select…</option>
                                <option value="Semicon Services">Semicon Services</option>
                                <option value="Embedded Services">Embedded Services</option>
                                <option value="Software / Web / Mobile">Software / Web / Mobile</option>
                                <option value="Artificial Intelligence">Artificial Intelligence</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Budget</label>
                            <select class="form-select" name="estimated_budget">
                                <option value="">Select…</option>
                                <option value="Under $1,000">Under $1,000</option>
                                <option value="$1,000 – $5,000">$1,000 – $5,000</option>
                                <option value="$5,000 – $20,000">$5,000 – $20,000</option>
                                <option value="$20,000+">$20,000+</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Project Details *</label>
                            <textarea class="form-control" name="requirements" rows="5" required></textarea>
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="button" class="btn btn-g quote-send-btn" data-send="email">
                                <i class="bi bi-envelope"></i> Send by Email
                            </button>
                            <button type="button" class="btn btn-wa quote-send-btn" data-send="wa">
                                <i class="bi bi-whatsapp"></i> Send on WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="qside">
                    <h4>Why request a quote?</h4>
                    <ul class="tick">
                        <li><i class="bi bi-check-circle-fill"></i> Free consultation</li>
                        <li><i class="bi bi-check-circle-fill"></i> Reply within 24 hours</li>
                        <li><i class="bi bi-check-circle-fill"></i> Transparent pricing</li>
                        <li><i class="bi bi-check-circle-fill"></i> NDA-friendly process</li>
                    </ul>
                    <a href="<?= site_url('contact') ?>" class="btn btn-mint">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('quotationForm');
    const alertBox = document.getElementById('quoteAlert');
    const buttons = document.querySelectorAll('.quote-send-btn');

    function showAlert(type, msg) {
        alertBox.className = 'alert alert-' + type + ' mb-3';
        alertBox.innerHTML = msg;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const channel = btn.getAttribute('data-send') || 'email';
            const formData = new FormData(form);
            formData.append('send_channel', channel);

            buttons.forEach(b => b.disabled = true);

            fetch(form.getAttribute('action'), {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.csrf_hash) {
                    const csrfInput = document.getElementById('csrfTokenField');
                    if (csrfInput) csrfInput.value = data.csrf_hash;
                }

                if (data.status) {
                    showAlert('success', data.message + (data.quotation_no ? ' <strong>(' + data.quotation_no + ')</strong>' : ''));

                    const nameVal = form.querySelector('[name="full_name"]').value.trim();
                    const emailVal = form.querySelector('[name="email"]').value.trim();
                    const phoneVal = form.querySelector('[name="phone"]').value.trim();
                    const companyVal = form.querySelector('[name="company_name"]').value.trim();
                    const serviceVal = form.querySelector('[name="service_type"]').value.trim();
                    const budgetVal = form.querySelector('[name="estimated_budget"]').value.trim();
                    const detailsVal = form.querySelector('[name="requirements"]').value.trim();

                    const textSummary =
                        'Quotation: ' + (data.quotation_no || '') + '\n' +
                        'Name: ' + nameVal + '\n' +
                        'Email: ' + emailVal + '\n' +
                        'Phone: ' + phoneVal + '\n' +
                        (companyVal ? 'Company: ' + companyVal + '\n' : '') +
                        'Service: ' + serviceVal + '\n' +
                        (budgetVal ? 'Budget: ' + budgetVal + '\n' : '') +
                        'Details: ' + detailsVal;

                    form.reset();

                
                    const companyEmail = 'info@example.com';
                    const companyWa    = '8801700000000';

                    if (channel === 'wa') {
                        window.open('https://wa.me/' + companyWa + '?text=' + encodeURIComponent(textSummary), '_blank');
                    } else if (channel === 'email') {
                        const mailtoUrl = 'mailto:' + encodeURIComponent(companyEmail) +
                            '?subject=' + encodeURIComponent('Quotation Request - ' + (data.quotation_no || serviceVal)) +
                            '&body=' + encodeURIComponent(textSummary);
                        window.location.href = mailtoUrl;
                    }
                } else {
                    showAlert('danger', data.message || 'Could not submit quotation.');
                }
            })
            .catch(() => {
                showAlert('danger', 'Network error occurred. Please try again.');
            })
            .finally(() => {
                buttons.forEach(b => b.disabled = false);
            });
        });
    });
});
</script>
<?php
$wa_raw = !empty($site['whatsapp']) ? $site['whatsapp'] : (!empty($site['phone']) ? $site['phone'] : '8801829107469');
$wa_clean = preg_replace('/[^0-9]/', '', (string) $wa_raw);
?>

<section class="phead" style="background-image: url('<?= base_url('assets/images/banner-contact.jpg') ?>')">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you</p>
        <nav class="crumb">
            <a href="<?= base_url() ?>">Home</a> <i class="bi bi-chevron-right"></i> <span>Contact</span>
        </nav>
    </div>
</section>

<section>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="eyebrow justify-content-start">Get in touch <i class="bi bi-text-left"></i></div>
                <h2 class="mb-3">Let’s talk about your project</h2>

                <div class="cinfo">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                        <h6>Address</h6>
                        <span><?= html_escape($site['address'] ?? '') ?></span>
                    </div>
                </div>

                <div class="cinfo">
                    <i class="bi bi-telephone"></i>
                    <div>
                        <h6>Phone</h6>
                        <span><?= html_escape($site['phone'] ?? '') ?></span>
                    </div>
                </div>

                <div class="cinfo">
                    <i class="bi bi-envelope"></i>
                    <div>
                        <h6>Email</h6>
                        <span><?= html_escape($site['email'] ?? '') ?></span>
                    </div>
                </div>

                <div class="cinfo">
                    <i class="bi bi-clock"></i>
                    <div>
                        <h6>Open Hours</h6>
                        <span><?= html_escape($site['office_hours'] ?? '') ?></span>
                    </div>
                </div>

                <div class="social dark mt-3">
                    <?php if (!empty($site['facebook'])): ?>
                        <a href="<?= html_escape($site['facebook']) ?>" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($site['linkedin'])): ?>
                        <a href="<?= html_escape($site['linkedin']) ?>" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($site['instagram'])): ?>
                        <a href="<?= html_escape($site['instagram']) ?>" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <form id="contactForm" class="fcard" data-subject="Contact Message" onsubmit="return false;">
                    <div id="contactAlert" class="alert d-none mb-3" role="alert"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input class="form-control" type="text" name="name" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input class="form-control" type="email" name="email" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input class="form-control" type="tel" name="phone" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subject</label>
                            <input class="form-control" type="text" name="subject" />
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" name="message" rows="5" required></textarea>
                        </div>
                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="button" class="btn btn-g send-btn" data-send="email">
                                <i class="bi bi-envelope"></i> Send by Email
                            </button>
                            <button type="button" class="btn btn-wa send-btn" data-send="wa">
                                <i class="bi bi-whatsapp"></i> Send on WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($site['map'])): ?>
<div class="map">
    <iframe src="<?= html_escape($site['map']) ?>" loading="lazy" title="Map"></iframe>
</div>
<?php endif; ?>

<script>
(function () {
    const form = document.getElementById("contactForm");
    const alertBox = document.getElementById("contactAlert");
    const buttons = form.querySelectorAll(".send-btn");
    const ajaxUrl = "<?= site_url('contact/send') ?>";
    const waNumber = "<?= html_escape($wa_clean) ?>";
    let csrfName = "<?= $this->security->get_csrf_token_name() ?>";
    let csrfHash = "<?= $this->security->get_csrf_hash() ?>";

    function showAlert(type, text) {
        alertBox.className = "alert mb-3 alert-" + (type === "success" ? "success" : "danger");
        alertBox.textContent = text;
        alertBox.classList.remove("d-none");
        alertBox.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }

    buttons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            if (!form.reportValidity()) {
                return;
            }

            const channel = btn.getAttribute("data-send") || "email";
            const formData = new FormData(form);
            formData.append("send_channel", channel);
            formData.append(csrfName, csrfHash);

            buttons.forEach((b) => (b.disabled = true));

            fetch(ajaxUrl, {
                method: "POST",
                body: formData,
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then((res) => res.json())
            .then((data) => {
                if (data.csrf_hash) {
                    csrfHash = data.csrf_hash;
                }

                if (data.status === "success") {
                    showAlert("success", data.message);
                    form.reset();

                    if (data.channel === "wa" && data.data && waNumber) {
                        const text = encodeURIComponent(
                            "Name: " + data.data.name + "\n" +
                            "Email: " + data.data.email + "\n" +
                            "Phone: " + (data.data.phone || "-") + "\n" +
                            "Subject: " + data.data.subject + "\n" +
                            "Message: " + data.data.message
                        );
                        window.open("https://wa.me/" + waNumber + "?text=" + text, "_blank");
                    }
                } else {
                    showAlert("error", data.message || "Could not save the message. Please try again.");
                }
            })
            .catch(() => {
                showAlert("error", "Server error occurred. Please try again.");
            })
            .finally(() => {
                buttons.forEach((b) => (b.disabled = false));
            });
        });
    });
})();
</script>
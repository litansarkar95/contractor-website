
<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url(<?= base_url() ?>assets/images/slide1.svg)">
  <div class="container">
    <h1>যোগাযোগ</h1>
    <p>যেকোনো প্রয়োজনে আমরা আছি — ফোন, মেসেজ বা সরাসরি অফিসে আসুন।</p>
    <div class="crumb"><a href="<?= base_url(); ?>">হোম</a><span>/</span>যোগাযোগ</div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row g-3 g-lg-4 mb-5">
      <div class="col-6 col-lg-3 reveal"><div class="c-card"><div class="ico"><i class="bi bi-telephone"></i></div><h6>ফোন</h6><a href="tel:<?= html_escape($site['phone'] ?? '') ?>"><?= html_escape($site['phone'] ?? '') ?></a></div></div>
      <div class="col-6 col-lg-3 reveal" data-delay="100"><div class="c-card"><div class="ico"><i class="bi bi-envelope"></i></div><h6>ইমেইল</h6><a href="mailto:<?= html_escape($site['email'] ?? '') ?>"><?= html_escape($site['email'] ?? '') ?></a></div></div>
      <div class="col-6 col-lg-3 reveal" data-delay="200"><div class="c-card"><div class="ico"><i class="bi bi-geo-alt"></i></div><h6>ঠিকানা</h6><span><?= html_escape($site['address'] ?? '') ?></span></div></div>
      <div class="col-6 col-lg-3 reveal" data-delay="300"><div class="c-card"><div class="ico"><i class="bi bi-clock"></i></div><h6>অফিস সময়</h6><span><?= html_escape($site['office_hours'] ?? '') ?></span></div></div>
    </div>
    <div class="row g-4 g-lg-5">
      <div class="col-lg-6 reveal"><div class="form-box"><h4 class="mb-1">বার্তা পাঠান</h4><p class="text-muted mb-4">আপনার প্রশ্ন বা প্রয়োজন লিখুন, আমরা দ্রুত উত্তর দেব।</p><form data-wa="<?= html_escape($site['phone'] ?? '') ?>" data-title="ওয়েবসাইট থেকে নতুন বার্তা">
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label" for="cName">আপনার নাম *</label><input type="text" id="cName" name="name" data-label="নাম" class="form-control" autocomplete="name" required></div>
    <div class="col-md-6"><label class="form-label" for="cPhone">মোবাইল নম্বর *</label><input type="tel" id="cPhone" name="phone" data-label="মোবাইল" class="form-control" autocomplete="tel" inputmode="tel" required></div>
    <div class="col-12"><label class="form-label" for="cMsg">বার্তা *</label><textarea id="cMsg" name="message" data-label="বার্তা" class="form-control" rows="4" required></textarea></div>
    <div class="col-12 d-grid d-sm-flex gap-2">
      <button type="submit" class="btn btn-gold"><i class="bi bi-whatsapp me-1"></i> WhatsApp-এ পাঠান</button>
      <button type="button" class="btn btn-outline-navy" data-mail="info@example.com"><i class="bi bi-envelope me-1"></i> ইমেইলে পাঠান</button>
    </div>
  </div>
</form></div></div>
       <?php if (!empty($site['map'])): ?>
      <div class="col-lg-6 reveal" data-delay="150">
        <div class="map-wrap">
     
        <iframe src="<?= html_escape($site['map']) ?>" title="অফিসের অবস্থান"
             loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
           
            </div>
            
            </div>
             <?php endif; ?>
    </div>
  </div>
</section>

<section class="bg-soft">
  <div class="container" style="max-width:860px">
    <div class="sec-head reveal "><span class="eyebrow">প্রশ্নোত্তর</span><h2>সাধারণ জিজ্ঞাসা</h2><div class="bar"></div></div>
    <div class="reveal"><div class="accordion" id="cfaq"><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cfaq0" aria-expanded="true">কোটেশন পেতে কত সময় লাগে?</button></h3><div id="cfaq0" class="accordion-collapse collapse show" data-bs-parent="#cfaq"><div class="accordion-body">সাধারণত ২৪–৪৮ ঘণ্টার মধ্যে যোগাযোগ করা হয়। বড় প্রজেক্টে সাইট পরিদর্শনের পর বিস্তারিত কোটেশন দেওয়া হয়।</div></div></div><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cfaq1" aria-expanded="false">সরকারি টেন্ডারের জন্য কি আলাদা প্রক্রিয়া?</button></h3><div id="cfaq1" class="accordion-collapse collapse" data-bs-parent="#cfaq"><div class="accordion-body">সরকারি টেন্ডার নির্ধারিত নীতিমালা অনুযায়ী হয়। টেন্ডার আইডি দিলে আমরা সেই অনুযায়ী প্রয়োজনীয় তথ্য ও কাগজপত্র সরবরাহ করব।</div></div></div><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cfaq2" aria-expanded="false">কোন কোন এলাকায় কাজ করেন?</button></h3><div id="cfaq2" class="accordion-collapse collapse" data-bs-parent="#cfaq"><div class="accordion-body">মূলত রাজশাহী বিভাগে। অন্য এলাকার প্রজেক্টের জন্যও যোগাযোগ করতে পারেন।</div></div></div></div></div>
  </div>
</section>
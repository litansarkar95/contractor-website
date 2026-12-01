
<section class="page-hero" style="background-image:linear-gradient(90deg,rgba(7,26,46,.93),rgba(7,26,46,.7)),url(<?= base_url() ?>assets/images/slide1.svg)">
  <div class="container">
    <h1>কোটেশনের অনুরোধ</h1>
    <p>আপনার কাজের তথ্য দিন। আমরা যোগাযোগ করে বিস্তারিত কোটেশন পাঠাব।</p>
    <div class="crumb"><a href="<?= base_url() ?>">হোম</a><span>/</span>কোটেশন</div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-4 order-lg-2">
        <div class="q-side reveal">
          <h4 class="mb-4">কোটেশন কীভাবে পাবেন</h4>
          <div class="q-step"><div class="n">১</div><div><b>ফর্ম পূরণ করুন</b><p>কাজের ধরন, স্থান ও আনুমানিক পরিমাণ জানান।</p></div></div>
          <div class="q-step"><div class="n">২</div><div><b>আমরা যোগাযোগ করব</b><p>২৪–৪৮ ঘণ্টার মধ্যে আপনার সাথে কথা বলব।</p></div></div>
          <div class="q-step"><div class="n">৩</div><div><b>সাইট পরিদর্শন</b><p>প্রয়োজনে সরেজমিনে দেখে সঠিক হিসাব করব।</p></div></div>
          <div class="q-step"><div class="n">৪</div><div><b>লিখিত কোটেশন</b><p>বিস্তারিত বিল অব কোয়ান্টিটিসহ কোটেশন পাবেন।</p></div></div>
          <hr style="border-color:rgba(255,255,255,.2)">
          <p class="mb-1" style="color:rgba(255,255,255,.7);font-size:.9rem">সরাসরি কথা বলতে চান?</p>
          <a href="tel:<?= html_escape($site['phone'] ?? '') ?>" class="btn btn-gold w-100 mt-2"><i class="bi bi-telephone-fill me-1"></i> কল করুন</a>
        </div>
      </div>
      <div class="col-lg-8 order-lg-1">
        <div class="form-box reveal">
          <h4 class="mb-1">আপনার তথ্য ও কাজের বিবরণ</h4>
          <p class="text-muted mb-4">* চিহ্নিত ঘরগুলো অবশ্যই পূরণ করুন।</p>
          <form data-wa="8801XXXXXXXXX" data-title="কোটেশনের অনুরোধ">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="qName">আপনার নাম *</label><input type="text" id="qName" name="name" data-label="নাম" class="form-control" autocomplete="name" required></div>
              <div class="col-md-6"><label class="form-label" for="qOrg">প্রতিষ্ঠান / দপ্তরের নাম</label><input type="text" id="qOrg" name="org" data-label="প্রতিষ্ঠান" class="form-control" autocomplete="organization"></div>
              <div class="col-md-6"><label class="form-label" for="qPhone">মোবাইল নম্বর *</label><input type="tel" id="qPhone" name="phone" data-label="মোবাইল" class="form-control" autocomplete="tel" inputmode="tel" required></div>
              <div class="col-md-6"><label class="form-label" for="qEmail">ইমেইল</label><input type="email" id="qEmail" name="email" data-label="ইমেইল" class="form-control" autocomplete="email"></div>
              <div class="col-md-6"><label class="form-label" for="qType">কাজের ধরন *</label>
                <select id="qType" name="type" data-label="কাজের ধরন" class="form-select" required><option value="" selected disabled>নির্বাচন করুন</option><option>রাস্তা নির্মাণ</option><option>ব্রিজ / সেতু নির্মাণ</option><option>কালভার্ট / ড্রেন নির্মাণ</option><option>সংস্কার ও রক্ষণাবেক্ষণ</option><option>অন্যান্য</option></select></div>
              <div class="col-md-6"><label class="form-label" for="qLoc">কাজের স্থান *</label><input type="text" id="qLoc" name="location" data-label="স্থান" class="form-control" placeholder="উপজেলা, জেলা" required></div>
              <div class="col-md-6"><label class="form-label" for="qSize">আনুমানিক পরিমাণ / দৈর্ঘ্য</label><input type="text" id="qSize" name="size" data-label="পরিমাণ" class="form-control" placeholder="যেমন: ৩ কি.মি. / ৪০ মিটার"></div>
              <div class="col-md-6"><label class="form-label" for="qTime">কাজ শুরুর আনুমানিক সময়</label><input type="text" id="qTime" name="time" data-label="শুরুর সময়" class="form-control" placeholder="যেমন: জানুয়ারি ২০২৭"></div>
              <div class="col-12"><label class="form-label" for="qDesc">কাজের বিবরণ *</label><textarea id="qDesc" name="desc" data-label="বিবরণ" class="form-control" rows="4" placeholder="কাজের সংক্ষিপ্ত বিবরণ লিখুন" required></textarea></div>
              <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="qAgree" required><label class="form-check-label" for="qAgree">আমি <a href="privacy-policy.html" target="_blank">গোপনীয়তা নীতি</a> ও <a href="terms.html" target="_blank">শর্তাবলী</a> পড়েছি ও সম্মত।</label></div></div>
              <div class="col-12 d-grid d-sm-flex gap-2">
                <button type="submit" class="btn btn-gold"><i class="bi bi-whatsapp me-1"></i> WhatsApp-এ পাঠান</button>
                <button type="button" class="btn btn-outline-navy" data-mail="info@example.com"><i class="bi bi-envelope me-1"></i> ইমেইলে পাঠান</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-soft">
  <div class="container" style="max-width:860px">
    <div class="sec-head reveal "><span class="eyebrow">প্রশ্নোত্তর</span><h2>কোটেশন নিয়ে সাধারণ প্রশ্ন</h2><div class="bar"></div></div>
    <div class="reveal"><div class="accordion" id="faq"><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="true">কোটেশন পেতে কত সময় লাগে?</button></h3><div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body">সাধারণত ২৪–৪৮ ঘণ্টার মধ্যে যোগাযোগ করা হয়। বড় প্রজেক্টে সাইট পরিদর্শনের পর বিস্তারিত কোটেশন দেওয়া হয়।</div></div></div><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">সরকারি টেন্ডারের জন্য কি আলাদা প্রক্রিয়া?</button></h3><div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">সরকারি টেন্ডার নির্ধারিত নীতিমালা অনুযায়ী হয়। টেন্ডার আইডি দিলে আমরা সেই অনুযায়ী প্রয়োজনীয় তথ্য ও কাগজপত্র সরবরাহ করব।</div></div></div><div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">কোন কোন এলাকায় কাজ করেন?</button></h3><div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">মূলত রাজশাহী বিভাগে। অন্য এলাকার প্রজেক্টের জন্যও যোগাযোগ করতে পারেন।</div></div></div></div></div>
  </div>
</section>
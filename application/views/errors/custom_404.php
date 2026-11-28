<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
 <title><?php echo isset($title) ? $title : ''; ?> – <?= $site['name'] ?></title>
<meta name="description" content="এই পেজটি পাওয়া যায়নি।">
<meta name="theme-color" content="#0b2540">
<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
<script>document.documentElement.classList.add('js')</script>
</head>
<body data-page="404">

<main class="err-page">
  <div>
    <div class="err-code">৪০৪</div>
    <h2 class="mb-2">পেজটি খুঁজে পাওয়া যায়নি</h2>
    <p style="color:rgba(255,255,255,.75)" class="mb-4">আপনি যে পেজটি খুঁজছেন তা সরানো হয়েছে, নাম বদলেছে বা কখনো ছিল না।</p>
    <div class="d-flex flex-wrap gap-2 justify-content-center">
      <a href="<?= base_url(); ?>" class="btn btn-gold"><i class="bi bi-house me-1"></i> হোমে যান</a>
      <a href="<?= base_url(); ?>projects" class="btn btn-outline-light-x">প্রজেক্ট দেখুন</a>
      <a href="<?= base_url(); ?>contact" class="btn btn-outline-light-x">যোগাযোগ</a>
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url(); ?>assets/js/script.js"></script>
</body>
</html>

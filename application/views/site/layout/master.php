<!doctype html>
<html lang="bn">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
           <title><?php echo isset($title) ? $title : ''; ?> – <?= $site['name'] ?></title>
        <meta
            name="description"
            content="রাজশাহী বিভাগের বিশ্বস্ত সরকারি-বেসরকারি ঠিকাদার। রাস্তা, ব্রিজ, কালভার্ট ও অবকাঠামো নির্মাণে দক্ষতা ও গুণগত মান।"
        />
        <meta name="theme-color" content="#0b2540" />
        <link rel="icon" href="images/favicon.svg" type="image/svg+xml" />
        <link rel="preconnect" href="https://cdn.jsdelivr.net" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet"
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />
        <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet" />
        <script>
            document.documentElement.classList.add("js");
        </script>
    </head>
    <body data-page="home">
        <div class="preloader" aria-hidden="true">
            <div class="brand-mark"><i class="bi bi-bricks"></i></div>
        </div>
        <div class="scroll-progress"><i></i></div>

        <header class="site-header">
            <div class="topbar d-none d-md-block">
                <div class="container d-flex flex-wrap justify-content-between">
                    <div>
                        <a href="tel:<?= $site['phone'] ?>"><i class="bi bi-telephone-fill"></i><?= $site['phone'] ?></a>
                        <a href="mailto:<?= $site['email'] ?>"><i class="bi bi-envelope-fill"></i><?= $site['email'] ?></a>
                    </div>
                    <div>
                        <span><i class="bi bi-clock-fill"></i><?= $site['office_hours'] ?></span>
                    </div>
                </div>
            </div>
            <?php include(APPPATH . 'views/site/layout/header.php'); ?>
        </header>

        <?php
             if(isset($content)){
               echo $content;
             }
             
             ?>
     <?php include(APPPATH . 'views/site/layout/footer.php'); ?>
      

        <div class="float-bar">
            <a class="call" href="tel:+8801XXXXXXXXX"><i class="bi bi-telephone-fill me-1"></i> কল</a>
            <a class="wa" href="https://wa.me/8801XXXXXXXXX" target="_blank" rel="noopener"
                ><i class="bi bi-whatsapp me-1"></i> WhatsApp</a
            >
        </div>
        <button class="to-top" type="button" aria-label="উপরে যান"><i class="bi bi-arrow-up"></i></button>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?= base_url(); ?>assets/js/script.js"></script>
    </body>
</html>

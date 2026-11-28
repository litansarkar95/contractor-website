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

        <footer class="site-footer">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-12">
                        <a class="navbar-brand mb-3" href="index.html"
                            ><span class="brand-mark"><i class="bi bi-bricks"></i></span
                            ><span class="brand-text">প্রতিষ্ঠানের নাম</span></a
                        >
                        <p>
                            রাজশাহী বিভাগে সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা, ব্রিজ ও অবকাঠামো নির্মাণে
                            বিশ্বস্ত নাম।
                        </p>
                        <div class="social">
                            <a href="#" target="_blank" rel="noopener" aria-label="Facebook"
                                ><i class="bi bi-facebook"></i></a
                            ><a href="#" target="_blank" rel="noopener" aria-label="YouTube"
                                ><i class="bi bi-youtube"></i></a
                            ><a href="https://wa.me/8801XXXXXXXXX" target="_blank" rel="noopener" aria-label="WhatsApp"
                                ><i class="bi bi-whatsapp"></i></a
                            ><a href="#" target="_blank" rel="noopener" aria-label="LinkedIn"
                                ><i class="bi bi-linkedin"></i
                            ></a>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <h6>দ্রুত লিংক</h6>
                        <ul>
                            <li><a href="about.html">আমাদের সম্পর্কে</a></li>
                            <li><a href="projects.html">প্রজেক্ট</a></li>
                            <li><a href="gallery.html">গ্যালারি</a></li>
                            <li><a href="certificates.html">লাইসেন্স ও সনদ</a></li>
                            <li><a href="quotation.html">কোটেশন</a></li>
                            <li><a href="contact.html">যোগাযোগ</a></li>
                            <li><a href="login.html">লগইন</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <h6>কাজের ধরন</h6>
                        <ul>
                            <li><a href="services.html#road">রাস্তা নির্মাণ</a></li>
                            <li><a href="services.html#bridge">ব্রিজ ও সেতু</a></li>
                            <li><a href="services.html#culvert">কালভার্ট ও ড্রেন</a></li>
                            <li><a href="services.html#repair">সংস্কার ও রক্ষণাবেক্ষণ</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-4 col-lg-3">
                        <h6>যোগাযোগ</h6>
                        <ul>
                            <li><i class="bi bi-telephone"></i><a href="tel:+8801XXXXXXXXX">+৮৮০ ১XXX-XXXXXX</a></li>
                            <li>
                                <i class="bi bi-envelope"></i><a href="mailto:info@example.com">info@example.com</a>
                            </li>
                            <li><i class="bi bi-geo-alt"></i>আপনার এলাকা, রাজশাহী, বাংলাদেশ</li>
                        </ul>
                    </div>
                </div>
                <div class="foot-bottom">
                    <span>© ২০২৬ প্রতিষ্ঠানের নাম। সর্বস্বত্ব সংরক্ষিত।</span>
                    <span class="foot-legal"
                        ><a href="privacy-policy.html">গোপনীয়তা নীতি</a><a href="terms.html">শর্তাবলী</a></span
                    >
                </div>
            </div>
        </footer>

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

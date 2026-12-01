  <footer class="site-footer">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-12">
                        <a class="navbar-brand mb-3" href="<?= base_url(); ?>"
                            ><span class="brand-mark"><i class="bi bi-bricks"></i></span
                            ><span class="brand-text"><?= $site['name'] ?> <br><p style="font-size:11px"><?= $site['short_description'] ?>   </p></span></a
                        >
                        
                       
                     
                        <div class="social">
                            <a href="<?= $site['facebook'] ?>" target="_blank" rel="noopener" aria-label="Facebook"
                                ><i class="bi bi-facebook"></i></a
                            ><a href="<?= $site['linkedin'] ?>" target="_blank" rel="noopener" aria-label="YouTube"
                                ><i class="bi bi-youtube"></i></a
                            ><a href="https://wa.me/<?= $site['phone'] ?>" target="_blank" rel="noopener" aria-label="WhatsApp"
                                ><i class="bi bi-whatsapp"></i></a
                            ><a href="<?= $site['linkedin'] ?>" target="_blank" rel="noopener" aria-label="LinkedIn"
                                ><i class="bi bi-linkedin"></i
                            ></a>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <h6>দ্রুত লিংক</h6>
                        <ul>
                            <li><a href="<?= base_url(); ?>about">আমাদের সম্পর্কে</a></li>
                            <li><a href="<?= base_url(); ?>gallery">গ্যালারি</a></li>
                            <li><a href="<?= base_url(); ?>quotation">কোটেশন</a></li>
                            <li><a href="<?= base_url(); ?>contact">যোগাযোগ</a></li>
                            <li><a href="<?= base_url(); ?>login">লগইন</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <h6>কাজের ধরন</h6>
                        <ul>
                            <li><a href="<?= base_url(); ?>services#road">রাস্তা নির্মাণ</a></li>
                            <li><a href="services#bridge">ব্রিজ ও সেতু</a></li>
                            <li><a href="services#culvert">কালভার্ট ও ড্রেন</a></li>
                            <li><a href="services#repair">সংস্কার ও রক্ষণাবেক্ষণ</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-4 col-lg-3">
                        <h6>যোগাযোগ</h6>
                        <ul>
                            <li><i class="bi bi-telephone"></i><a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></li>
                            <li>
                                <i class="bi bi-envelope"></i><a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a>
                            </li>
                            <li><i class="bi bi-geo-alt"></i><?= $site['address'] ?></li>
                        </ul>
                    </div>
                </div>
                <div class="foot-bottom">
                    <span>© ২০২৬ <?= $site['name'] ?>। সর্বস্বত্ব সংরক্ষিত।</span>
                    <span class="foot-legal"
                        ><a href="<?= base_url(); ?>privacy-policy">গোপনীয়তা নীতি</a><a href="<?= base_url(); ?>terms">শর্তাবলী</a></span
                    >
                </div>
            </div>
        </footer>
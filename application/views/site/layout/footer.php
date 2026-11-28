  <footer>
            <div class="container">
                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3">
                        <h5><?= $site['name'] ?></h5>
                        <p><?= $site['short_description'] ?>.</p>
                        <a href="quotation.html" class="btn btn-mint btn-sm mb-3">Get a Quotation</a>
                        <h5>Follow Us</h5>
                        <div class="social">
                            <a href="<?= $site['facebook'] ?>" aria-label="Facebook"><i class="bi bi-facebook"></i></a
                            ><a href="<?= $site['twitter'] ?>" aria-label="X"><i class="bi bi-twitter-x"></i></a
                            ><a href="<?= $site['instagram'] ?>" aria-label="Instagram"><i class="bi bi-instagram"></i></a
                            ><a href="<?= $site['linkedin'] ?>" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <h5> Links</h5>
                        <?php
                        $footer_links = get_header_menu_tree('footer', 5); 
                        ?>
                        <ul>
                            <?php foreach ($footer_links as $link): ?>
                        <?php
                        $href   = html_escape(resolve_menu_href($link));
                        $title  = html_escape($link->title);
                        $target = html_escape($link->target ?: '_self');
                        ?>
                 <li><a href="<?= $href ?>" target="<?= $target ?>"><?= $title ?></a></li>
             <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <h5>Our Offices:</h5>
                        <ul>
                            <li><i class="bi bi-geo-alt"></i> <?= $site['address'] ?></li>
                            <li><i class="bi bi-telephone"></i> <?= $site['phone'] ?></li>
                            <li><i class="bi bi-envelope"></i> <?= $site['email'] ?></li>
                       
                        </ul>
                        <h5>Open Hours:</h5>
                        <p><?= $site['office_hours'] ?></p>
                    </div>
                      <div class="col-sm-6 col-lg-2">
                        <h5>Quick Links</h5>
                      
                         <?php
                        $footer_links = get_header_menu_tree('sidebar', 5); 
                        ?>
                        <ul>
                            <?php foreach ($footer_links as $link): ?>
                        <?php
                        $href   = html_escape(resolve_menu_href($link));
                        $title  = html_escape($link->title);
                        $target = html_escape($link->target ?: '_self');
                        ?>
                 <li><a href="<?= $href ?>" target="<?= $target ?>"><?= $title ?></a></li>
             <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="copy">© 2026 – <b><?= $site['name'] ?></b>. All rights reserved.</div>
            </div>
        </footer>
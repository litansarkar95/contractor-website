
      
        <section class="phead" style="background-image: url(<?= base_url() ?>assets/images/our_team_bg.jpg)">
            <div class="container">
                <h1>Our Team</h1>
                <p>The people behind our success</p>
                <nav class="crumb">
                    <a href="<?= base_url(); ?>">Home</a> <i class="bi bi-chevron-right"></i> <span>Our Team</span>
                </nav>
            </div>
        </section>
        <section class="team" id="team">
            <div class="container">
                <div class="sec-title">
                    <div class="eyebrow">
                        <i class="bi bi-text-left"></i> Meet The Experts <i class="bi bi-text-right"></i>
                    </div>
                    <h2>Our Team</h2>
                </div>
                <?php $team_members = !empty($team_members) ? $team_members : []; ?>
                <div class="row g-4 justify-content-center">
                 
                     <?php foreach ($team_members as $m): ?>
                          <?php
                $raw_photo = !empty($m->avatar_path) ? $m->avatar_path : 'images/team-1.jpg';
                $photo_src = preg_match('/^(https?:\/\/|\/)/i', $raw_photo) ? $raw_photo : base_url($raw_photo);
                $li_url    = !empty($m->linkedin_url) ? $m->linkedin_url : '#';
                $fb_url    = !empty($m->facebook_url) ? $m->facebook_url : '#';
                $mail_href = !empty($m->email) ? 'mailto:' . $m->email : '#';
                $tel_href  = !empty($m->mobile_number) ? 'tel:' . preg_replace('/[^+\d]/', '', $m->mobile_number) : '#';
                ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="tm">
                            <div class="ph">
                                <img src="<?= html_escape($photo_src) ?>" alt="<?= html_escape($m->full_name) ?>" loading="lazy" />
                                <div class="soc">
                                    <a href="<?= html_escape($m->linkedin_url) ?>" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a
                                    ><a href="<?= html_escape($m->facebook_url) ?>" aria-label="Facebook"><i class="bi bi-facebook"></i></a
                                    ><a href="<?= html_escape($m->email) ?>" aria-label="Email"><i class="bi bi-envelope"></i></a>
                                </div>
                            </div>
                            <div class="inf">
                                <h5><?= html_escape($m->full_name) ?></h5>
                                <div class="role"><?= html_escape($m->designation) ?></div>
                                <p><?= html_escape($m->	bio) ?></p>
                            </div>
                        </div>
                    </div>
                      <?php endforeach; ?>
                  
                </div>
                
                <div class="text-center mt-5">
                    <p class="mb-3">Want to work with great people?</p>
                    <a href="#" class="btn btn-g">Join Our Team <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
     
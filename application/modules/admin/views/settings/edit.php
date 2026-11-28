<main class="content">
    <div class="mx-auto" style="max-width: 1066px">
        <h1 class="page-title mb-4">Edit Website Settings</h1>

        

        <?php echo form_open('admin/settings', array('class' => 'card')); ?>
            <ul class="nav nav-tabs px-3 pt-3" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-basic" type="button" role="tab">
                        Basic Information
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-social" type="button" role="tab">
                        Social Media
                    </button>
                </li>
            </ul>

            <div class="card-body tab-content">
                <!-- Tab 1: Basic Information -->
                <div class="tab-pane fade show active" id="tab-basic" role="tabpanel">
                    <div class="mb-3">
                        <label class="form-label" for="basic_title">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="basic_title" name="title" value="<?php echo set_value('title', $settings['title']); ?>" required />
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="basic_name">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="basic_name" name="name" value="<?php echo set_value('name', $settings['name']); ?>" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="basic_name_bn">Name Bangla <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="basic_name_bn" name="name_bn" value="<?php echo set_value('name_bn', $settings['name_bn']); ?>" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="basic_email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="basic_email" name="email" value="<?php echo set_value('email', $settings['email']); ?>" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="basic_phone">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="basic_phone" name="phone" value="<?php echo set_value('phone', $settings['phone']); ?>" required />
                    </div>
                       <div class="mb-3">
                        <label class="form-label" for="whatsapp">Whatsapps <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="<?php echo set_value('whatsapp', $settings['whatsapp']); ?>" required />
                    </div>
                     <div class="mb-3">
                        <label class="form-label" for="office_hours">Office Hours </label>
                        <input type="text" class="form-control" id="office_hours" name="office_hours" value="<?php echo set_value('office_hours', $settings['office_hours']); ?>" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="basic_short_description">Short Description</label>
                        <textarea class="form-control" id="basic_short_description" name="short_description" rows="2"><?php echo set_value('short_description', $settings['short_description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo set_value('address', $settings['address']); ?></textarea>
                    </div>
                       <div class="mb-3">
                        <label class="form-label" for="map">Map</label>
                        <textarea class="form-control" id="map" name="map" rows="2"><?php echo set_value('map', $settings['map']); ?></textarea>
                    </div>
                </div>

                <!-- Tab 2: Social Media Links (Arranged in col-md-6 grids) -->
                <div class="tab-pane fade" id="tab-social" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="social_facebook">Facebook URL</label>
                            <input type="url" class="form-control" id="social_facebook" name="facebook" value="<?php echo set_value('facebook', $settings['facebook']); ?>" placeholder="https://facebook.com/..." />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="social_twitter">Twitter URL</label>
                            <input type="url" class="form-control" id="social_twitter" name="twitter" value="<?php echo set_value('twitter', $settings['twitter']); ?>" placeholder="https://twitter.com/..." />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="social_linkedin">LinkedIn URL</label>
                            <input type="url" class="form-control" id="social_linkedin" name="linkedin" value="<?php echo set_value('linkedin', $settings['linkedin']); ?>" placeholder="https://linkedin.com/..." />
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="social_instagram">Instagram URL</label>
                            <input type="url" class="form-control" id="social_instagram" name="instagram" value="<?php echo set_value('instagram', $settings['instagram']); ?>" placeholder="https://instagram.com/..." />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="social_youtube">YouTube URL/Channel</label>
                            <input type="text" class="form-control" id="social_youtube" name="youtube" value="<?php echo set_value('youtube', $settings['youtube']); ?>" placeholder="YouTube channel URL" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white text-end py-3">
                <a href="<?php echo site_url('admin'); ?>" class="btn btn-light border me-2">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Save Changes</button>
            </div>
        <?php echo form_close(); ?>
    </div>
</main>
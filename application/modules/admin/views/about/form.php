<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1">Edit About Page</h1>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= site_url('admin/cms_about/update') ?>" method="post" enctype="multipart/form-data">
    <?php if ($this->config->item('csrf_protection')): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <!-- 1. Who We Are Section -->
    <div class="card mb-3">
        <div class="card-header">1. Who We Are (Main Section)</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Eyebrow</label>
                    <input type="text" name="eyebrow" class="form-control" value="<?= html_escape($about->eyebrow) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Heading <span class="text-danger">*</span></label>
                    <input type="text" name="heading" class="form-control" value="<?= html_escape($about->heading) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5"><?= html_escape($about->description) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bullet Points (প্রতি লাইনে ১টি পয়েন্ট)</label>
                    <textarea name="tick_points" class="form-control" rows="5" placeholder="Custom software development&#10;Cloud & DevOps"><?= html_escape($about->tick_points ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">About Image</label>
                    <input type="file" name="about_image" class="form-control">
                    <?php if (!empty($about->image_path)): ?>
                        <img src="<?= base_url($about->image_path) ?>" style="height:64px;margin-top:8px;border-radius:6px;">
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="secondary_btn_text" class="form-control" value="<?= html_escape($about->secondary_btn_text) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Button URL</label>
                    <input type="text" name="secondary_btn_url" class="form-control" value="<?= html_escape($about->secondary_btn_url) ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Vision, Mission & Values -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>2. Vision, Mission &amp; Values</span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCardRow('foundationWrap', 'f_')">
                <i class="bi bi-plus-lg"></i> Add Item
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="foundation_eyebrow" class="form-control" value="<?= html_escape($about->foundation_eyebrow ?? 'Our Foundation') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="foundation_heading" class="form-control" value="<?= html_escape($about->foundation_heading ?? 'Vision, Mission & Values') ?>">
                </div>
            </div>
            <div id="foundationWrap">
                <?php foreach ($foundation as $item): ?>
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-3">
                            <input type="text" name="f_icon[]" class="form-control" placeholder="bi-eye" value="<?= html_escape($item->icon) ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="f_title[]" class="form-control" placeholder="Title" value="<?= html_escape($item->title) ?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="f_desc[]" class="form-control" placeholder="Description" value="<?= html_escape($item->description) ?>">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 3. Our Expertise -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>3. Our Expertise (Technology Stacks)</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addExpBtn">
                <i class="bi bi-plus-lg"></i> Add Category
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="expertise_eyebrow" class="form-control" value="<?= html_escape($about->expertise_eyebrow ?? 'Technology') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="expertise_heading" class="form-control" value="<?= html_escape($about->expertise_heading ?? 'Our Expertise') ?>">
                </div>
            </div>
            <div id="expertiseWrap">
                <?php foreach ($expertise as $exp): ?>
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-3">
                            <input type="text" name="exp_icon[]" class="form-control" placeholder="bi-code-slash" value="<?= html_escape($exp->icon) ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="exp_category[]" class="form-control" placeholder="Category (e.g. Web)" value="<?= html_escape($exp->category_title) ?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="exp_chips[]" class="form-control" placeholder="React, Node.js, Laravel" value="<?= html_escape($exp->tech_chips) ?>">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 4. How We Work (Process) -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>4. How We Work (Process)</span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCardRow('processWrap', 'p_')">
                <i class="bi bi-plus-lg"></i> Add Step
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="process_eyebrow" class="form-control" value="<?= html_escape($about->process_eyebrow ?? 'Process') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="process_heading" class="form-control" value="<?= html_escape($about->process_heading ?? 'How We Work') ?>">
                </div>
            </div>
            <div id="processWrap">
                <?php foreach ($process as $step): ?>
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-3">
                            <input type="text" name="p_icon[]" class="form-control" placeholder="bi-search" value="<?= html_escape($step->icon) ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="p_title[]" class="form-control" placeholder="Step Title" value="<?= html_escape($step->title) ?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="p_desc[]" class="form-control" placeholder="Description" value="<?= html_escape($step->description) ?>">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 5. Our Business Journey -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>5. Our Business Journey (Stats)</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addStatBtn">
                <i class="bi bi-plus-lg"></i> Add Stat
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Journey Heading</label>
                    <input type="text" name="journey_heading" class="form-control" value="<?= html_escape($about->journey_heading ?? 'Our Business Journey') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bottom Tagline</label>
                    <input type="text" name="journey_tagline" class="form-control" value="<?= html_escape($about->journey_tagline ?? '') ?>">
                </div>
            </div>
            <div id="statsWrap">
                <?php foreach ($stats as $st): ?>
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-md-2">
                            <input type="number" name="stat_from[]" class="form-control" placeholder="From (0)" value="<?= (int) $st->count_from ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="stat_to[]" class="form-control" placeholder="Number (e.g. 25)" value="<?= (int) $st->count_to ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="stat_suffix[]" class="form-control" placeholder="Suffix (+)" value="<?= html_escape($st->suffix) ?>">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="stat_label[]" class="form-control" placeholder="Label" value="<?= html_escape($st->label) ?>">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 6. Why Choose Us Tabs -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>6. Why Choose Us (Tabs Section)</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addTabBtn">
                <i class="bi bi-plus-lg"></i> Add Tab
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Eyebrow</label>
                    <input type="text" name="why_eyebrow" class="form-control" value="<?= html_escape($about->why_eyebrow ?? 'Why choose Labiba IT?') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Heading</label>
                    <input type="text" name="why_heading" class="form-control" value="<?= html_escape($about->why_heading ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="why_subtitle" class="form-control" value="<?= html_escape($about->why_subtitle ?? '') ?>">
                </div>
            </div>

            <div id="tabsWrap">
                <?php foreach ($tabs as $tb): ?>
                    <div class="border rounded p-3 mb-3 bg-light">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <label class="form-label small mb-1">Tab Button Title</label>
                                <input type="text" name="tab_title[]" class="form-control" value="<?= html_escape($tb->tab_title) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">Inner Eyebrow (Optional)</label>
                                <input type="text" name="tab_eyebrow[]" class="form-control" value="<?= html_escape($tb->eyebrow) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Inner Heading</label>
                                <input type="text" name="tab_heading[]" class="form-control" value="<?= html_escape($tb->heading) ?>">
                            </div>
                            <div class="col-md-1 text-end pt-3">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Description</label>
                                <textarea name="tab_description[]" class="form-control" rows="2"><?= html_escape($tb->description) ?></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Image</label>
                                <input type="file" name="tab_image[]" class="form-control">
                                <input type="hidden" name="tab_old_image[]" value="<?= html_escape($tb->image_path) ?>">
                                <?php if (!empty($tb->image_path)): ?>
                                    <img src="<?= base_url($tb->image_path) ?>" style="height:42px;margin-top:5px;">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Button Text &amp; URL</label>
                                <div class="input-group">
                                    <input type="text" name="tab_btn_text[]" class="form-control" placeholder="Text" value="<?= html_escape($tb->btn_text) ?>">
                                    <input type="text" name="tab_btn_url[]" class="form-control" placeholder="URL" value="<?= html_escape($tb->btn_url) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check2"></i> Update About Page
        </button>
    </div>
</form>

<script>
function addCardRow(wrapId, prefix) {
    const wrap = document.getElementById(wrapId);
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center mb-2';
    row.innerHTML = `
        <div class="col-md-3"><input type="text" name="${prefix}icon[]" class="form-control" placeholder="bi-star" value="bi-star"></div>
        <div class="col-md-3"><input type="text" name="${prefix}title[]" class="form-control" placeholder="Title"></div>
        <div class="col-md-5"><input type="text" name="${prefix}desc[]" class="form-control" placeholder="Description"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></div>
    `;
    wrap.appendChild(row);
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('addExpBtn').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2';
        row.innerHTML = `
            <div class="col-md-3"><input type="text" name="exp_icon[]" class="form-control" value="bi-code-slash"></div>
            <div class="col-md-3"><input type="text" name="exp_category[]" class="form-control" placeholder="Category"></div>
            <div class="col-md-5"><input type="text" name="exp_chips[]" class="form-control" placeholder="Skill 1, Skill 2, Skill 3"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></div>
        `;
        document.getElementById('expertiseWrap').appendChild(row);
    });

    document.getElementById('addStatBtn').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2';
        row.innerHTML = `
            <div class="col-md-2"><input type="number" name="stat_from[]" class="form-control" value="0"></div>
            <div class="col-md-3"><input type="number" name="stat_to[]" class="form-control" placeholder="25"></div>
            <div class="col-md-2"><input type="text" name="stat_suffix[]" class="form-control" placeholder="+"></div>
            <div class="col-md-4"><input type="text" name="stat_label[]" class="form-control" placeholder="Label"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></div>
        `;
        document.getElementById('statsWrap').appendChild(row);
    });

    document.getElementById('addTabBtn').addEventListener('click', function () {
        const box = document.createElement('div');
        box.className = 'border rounded p-3 mb-3 bg-light';
        box.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-md-4"><label class="form-label small mb-1">Tab Button Title</label><input type="text" name="tab_title[]" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small mb-1">Inner Eyebrow</label><input type="text" name="tab_eyebrow[]" class="form-control"></div>
                <div class="col-md-3"><label class="form-label small mb-1">Inner Heading</label><input type="text" name="tab_heading[]" class="form-control"></div>
                <div class="col-md-1 text-end pt-3"><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button></div>
                <div class="col-md-6"><label class="form-label small mb-1">Description</label><textarea name="tab_description[]" class="form-control" rows="2"></textarea></div>
                <div class="col-md-3"><label class="form-label small mb-1">Image</label><input type="file" name="tab_image[]" class="form-control"><input type="hidden" name="tab_old_image[]" value=""></div>
                <div class="col-md-3"><label class="form-label small mb-1">Button Text &amp; URL</label><div class="input-group"><input type="text" name="tab_btn_text[]" class="form-control" value="About Us"><input type="text" name="tab_btn_url[]" class="form-control" value="about"></div></div>
            </div>
        `;
        document.getElementById('tabsWrap').appendChild(box);
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-row');
        if (!btn) return;
        const item = btn.closest('.border.rounded') || btn.closest('.row');
        if (item && item.parentElement.children.length > 1) {
            item.remove();
        }
    });
});
</script>
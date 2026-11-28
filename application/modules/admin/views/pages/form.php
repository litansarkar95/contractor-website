<?php
$is_edit = !empty($page);
$action_url = $is_edit
    ? site_url('admin/cms_pages/update/' . $page->id)
    : site_url('admin/cms_pages/store');

$selected_related = [];
if ($is_edit && !empty($page->related_page_ids)) {
    $r_arr = json_decode($page->related_page_ids, true);
    if (is_array($r_arr)) {
        $selected_related = array_map('intval', $r_arr);
    }
}

$existing_gallery = [];
if ($is_edit && !empty($page->gallery_images)) {
    $g_arr = json_decode($page->gallery_images, true);
    if (is_array($g_arr)) {
        $existing_gallery = $g_arr;
    }
}

// Cards rows
$cards_rows = [];
$post_card_titles = $this->input->post('card_title', TRUE);
if (is_array($post_card_titles)) {
    $post_card_icons = $this->input->post('card_icon', TRUE) ?: [];
    $post_card_descs = $this->input->post('card_description', TRUE) ?: [];
    $post_card_urls  = $this->input->post('card_link_url', TRUE) ?: [];
    foreach ($post_card_titles as $idx => $t) {
        $cards_rows[] = (object) [
            'icon'        => $post_card_icons[$idx] ?? 'bi-check2-square',
            'title'       => $t,
            'description' => $post_card_descs[$idx] ?? '',
            'link_url'    => $post_card_urls[$idx] ?? '',
        ];
    }
} elseif (!empty($page_cards)) {
    $cards_rows = $page_cards;
} else {
    $cards_rows[] = (object) [
        'icon'        => 'bi-check2-square',
        'title'       => '',
        'description' => '',
        'link_url'    => '',
    ];
}

// Highlight / Key Points rows
$highlight_rows = [];
$post_highlights = $this->input->post('highlight_text', TRUE);
if (is_array($post_highlights)) {
    $post_hl_icons = $this->input->post('highlight_icon', TRUE) ?: [];
    foreach ($post_highlights as $idx => $txt) {
        $highlight_rows[] = (object) [
            'icon'       => $post_hl_icons[$idx] ?? 'bi-check-circle-fill',
            'point_text' => $txt,
        ];
    }
} elseif (!empty($page_highlights)) {
    $highlight_rows = $page_highlights;
} else {
    $highlight_rows[] = (object) [
        'icon'       => 'bi-check-circle-fill',
        'point_text' => '',
    ];
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="page-title mb-1"><?= $is_edit ? 'Edit Page' : 'Create New Page' ?></h1>
    </div>
    <a href="<?= site_url('admin/cms_pages') ?>" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back to list
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= validation_errors('<div>', '</div>') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= $action_url ?>" method="post" enctype="multipart/form-data">
    <?php if ($this->config->item('csrf_protection')): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <!-- Basic Information -->
    <div class="card mb-3">
        <div class="card-header">Basic Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Page Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control"
                           value="<?= set_value('title', $is_edit ? $page->title : '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control"
                           value="<?= set_value('subtitle', $is_edit ? $page->subtitle : '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control"
                           placeholder="auto-generated if blank"
                           value="<?= set_value('slug', $is_edit ? $page->slug : '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <input type="text" name="category_name" class="form-control"
                           placeholder="e.g. Semicon, Insights"
                           value="<?= set_value('category_name', $is_edit ? ($page->category_name ?? '') : '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Author</label>
                    <input type="text" name="author_name" class="form-control"
                           placeholder="e.g. Editorial Team"
                           value="<?= set_value('author_name', $is_edit ? ($page->author_name ?? '') : '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Content / Section Heading</label>
                    <input type="text" name="content_title" class="form-control"
                           value="<?= set_value('content_title', $is_edit ? $page->content_title : '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <?php $st = set_value('status', $is_edit ? $page->status : 1); ?>
                    <select name="status" class="form-select">
                        <option value="1" <?= (int) $st === 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= (int) $st === 0 ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Content / Details</label>
                    <textarea name="content" class="form-control" rows="7"><?= set_value('content', $is_edit ? $page->content : '', FALSE) ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Media & Files -->
    <div class="card mb-3">
        <div class="card-header">Media &amp; Attachments</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Banner Image (JPG, PNG, WEBP)</label>
                    <input type="file" name="banner_file" class="form-control">
                    <?php if ($is_edit && !empty($page->banner_image)): ?>
                        <div class="mt-2">
                            <img src="<?= base_url($page->banner_image) ?>" alt="Banner" style="height:64px;border-radius:6px;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Main / Feature Images</label>
                    <input type="file" name="gallery_files[]" class="form-control" multiple>
                    <?php if (!empty($existing_gallery)): ?>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php foreach ($existing_gallery as $g_img): ?>
                                <img src="<?= base_url($g_img) ?>" alt="Image" style="height:56px;border-radius:6px;">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Attachment File (PDF, DOC, ZIP)</label>
                    <input type="file" name="attachment_file" class="form-control">
                    <?php if ($is_edit && !empty($page->file)): ?>
                        <div class="mt-2 small">
                            <a href="<?= base_url($page->file) ?>" target="_blank">
                                <i class="bi bi-paperclip"></i> Current file
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Pages (Optional) -->
    <div class="card mb-3">
        <div class="card-header">Related Pages (Optional)</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Related Pages Position</label>
                    <?php $rel_pos = set_value('related_position', $is_edit ? ($page->related_position ?: 'none') : 'none'); ?>
                    <select name="related_position" class="form-select">
                        <option value="none" <?= $rel_pos === 'none' ? 'selected' : '' ?>>None (Default Layout)</option>
                        <option value="right" <?= $rel_pos === 'right' ? 'selected' : '' ?>>Right Sidebar</option>
                        <option value="bottom" <?= $rel_pos === 'bottom' ? 'selected' : '' ?>>Bottom</option>
                    </select>
                </div>

                <div class="col-md-7">
                    <label class="form-label">Select Related Pages</label>
                    <select name="related_page_ids[]" class="form-select" multiple size="3">
                        <?php foreach ($all_pages as $p): ?>
                            <?php if ($is_edit && (int) $p->id === (int) $page->id) continue; ?>
                            <option value="<?= (int) $p->id ?>" <?= in_array((int) $p->id, $selected_related, true) ? 'selected' : '' ?>>
                                <?= html_escape($p->title) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Cards (For Service Offering Pages) -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Service Cards (Optional - for Offering Pages)</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addCardBtn">
                <i class="bi bi-plus-lg"></i> Add Card
            </button>
        </div>
        <div class="card-body" id="cardsWrapper">
            <?php foreach ($cards_rows as $card): ?>
                <div class="row g-2 align-items-center mb-2 card-row border-bottom pb-2">
                    <div class="col-md-2">
                        <input type="text" name="card_icon[]" class="form-control"
                               placeholder="Icon (bi-cpu)" value="<?= html_escape($card->icon) ?>">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="card_title[]" class="form-control"
                               placeholder="Card Title" value="<?= html_escape($card->title) ?>">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="card_description[]" class="form-control"
                               placeholder="Short Description" value="<?= html_escape($card->description) ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="card_link_url[]" class="form-control"
                               placeholder="Link URL" value="<?= html_escape($card->link_url ?: '') ?>">
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Key Points / Highlights -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Key Points / Highlights</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addHighlightBtn">
                <i class="bi bi-plus-lg"></i> Add Point
            </button>
        </div>
        <div class="card-body" id="highlightsWrapper">
            <?php foreach ($highlight_rows as $hl): ?>
                <div class="row g-2 align-items-center mb-2 highlight-row">
                    <div class="col-md-3">
                        <input type="text" name="highlight_icon[]" class="form-control"
                               placeholder="Icon" value="<?= html_escape($hl->icon) ?>">
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="highlight_text[]" class="form-control"
                               placeholder="Key point text" value="<?= html_escape($hl->point_text) ?>">
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="d-flex gap-2 mb-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check2"></i> <?= $is_edit ? 'Update Page' : 'Save Page' ?>
        </button>
        <a href="<?= site_url('admin/cms_pages') ?>" class="btn btn-light border">Cancel</a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cardsWrapper = document.getElementById('cardsWrapper');
    const highlightsWrapper = document.getElementById('highlightsWrapper');

    document.getElementById('addCardBtn').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2 card-row border-bottom pb-2';
        row.innerHTML = `
            <div class="col-md-2">
                <input type="text" name="card_icon[]" class="form-control" placeholder="Icon (bi-cpu)" value="bi-check2-square">
            </div>
            <div class="col-md-3">
                <input type="text" name="card_title[]" class="form-control" placeholder="Card Title">
            </div>
            <div class="col-md-4">
                <input type="text" name="card_description[]" class="form-control" placeholder="Short Description">
            </div>
            <div class="col-md-2">
                <input type="text" name="card_link_url[]" class="form-control" placeholder="Link URL" value="">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        cardsWrapper.appendChild(row);
    });

    document.getElementById('addHighlightBtn').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center mb-2 highlight-row';
        row.innerHTML = `
            <div class="col-md-3">
                <input type="text" name="highlight_icon[]" class="form-control" placeholder="Icon" value="bi-check-circle-fill">
            </div>
            <div class="col-md-8">
                <input type="text" name="highlight_text[]" class="form-control" placeholder="Key point text">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        highlightsWrapper.appendChild(row);
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-row');
        if (!btn) return;
        const container = btn.parentElement.parentElement.parentElement;
        if (container.children.length > 1) {
            btn.parentElement.parentElement.remove();
        } else {
            btn.parentElement.parentElement.querySelectorAll('input').forEach(inp => inp.value = '');
        }
    });
});
</script>
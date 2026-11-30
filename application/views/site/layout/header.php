 <nav class="navbar navbar-expand-xl" aria-label="প্রধান মেনু">
                <div class="container">
                    <a class="navbar-brand" href="<?= base_url(); ?>"
                        ><span class="brand-mark"><i class="bi bi-bricks"></i></span
                        ><span class="brand-text"><?= $site['name'] ?><small><?= $site['short_description'] ?></small></span></a
                    >
                    <button
                        class="navbar-toggler"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mainMenu"
                        aria-controls="mainMenu"
                        aria-label="মেনু খুলুন"
                    >
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="mainMenu" aria-labelledby="mainMenuLabel">
                        <div class="offcanvas-header">
                            <span class="navbar-brand" id="mainMenuLabel"
                                ><span class="brand-mark"><i class="bi bi-bricks"></i></span
                                ><span class="brand-text"><?= $site['name'] ?></span></span
                            >
                            <button
                                type="button"
                                class="menu-close"
                                data-bs-dismiss="offcanvas"
                                aria-label="মেনু বন্ধ করুন"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="offcanvas-body">
                            <?php
$limit        = 8;
$header_menus = get_header_menu_tree('header', $limit);
$total_menus  = count($header_menus);
$idx          = 0;
?>
<ul class="navbar-nav ms-auto align-items-xl-center">
    <?php foreach ($header_menus as $item): ?>
        <?php
        $idx++;
        $is_last    = ($idx === $total_menus);
        $has_child  = !empty($item->children);
        $menu_case  = $has_child ? 'dropdown' : ($is_last ? 'cta' : 'link');
        $href       = html_escape(resolve_menu_href($item));
        $title      = html_escape($item->title);
        $target     = html_escape($item->target ?: '_self');
        $active_cls = is_menu_item_active($item) ? ' active' : '';
        $icon       = trim((string) ($item->icon ?? ''));
        $icon_class = html_escape($icon);
        ?>

        <?php switch ($menu_case):

            case 'dropdown': ?>
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle<?= $active_cls ?>"
                        href="<?= $href ?>"
                        target="<?= $target ?>"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <?php if ($icon_class !== ''): ?>
                            <i class="bi <?= $icon_class ?>"></i>
                        <?php endif; ?>
                        <?= $title ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php foreach ($item->children as $child): ?>
                            <?php
                            $c_href       = html_escape(resolve_menu_href($child));
                            $c_title      = html_escape($child->title);
                            $c_target     = html_escape($child->target ?: '_self');
                            $c_active_cls = is_menu_item_active($child) ? ' active' : '';
                            $c_icon       = trim((string) ($child->icon ?? ''));
                            $c_icon_class = html_escape($c_icon);
                            ?>
                            <li>
                                <a
                                    class="dropdown-item<?= $c_active_cls ?>"
                                    href="<?= $c_href ?>"
                                    target="<?= $c_target ?>"
                                >
                                    <?php if ($c_icon_class !== ''): ?>
                                        <i class="bi <?= $c_icon_class ?>"></i>
                                    <?php endif; ?>
                                    <?= $c_title ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php break;

            case 'cta': ?>
                <li class="nav-item ms-xl-2">
                    <a class="btn btn-gold nav-cta<?= $active_cls ?>" href="<?= $href ?>" target="<?= $target ?>">
                        <?php if ($icon_class !== ''): ?>
                            <i class="bi <?= $icon_class ?>"></i>
                        <?php endif; ?>
                        <?= $title ?>
                    </a>
                </li>
                <?php break;

            case 'link':
            default: ?>
                <li class="nav-item">
                    <a class="nav-link<?= $active_cls ?>" href="<?= $href ?>" target="<?= $target ?>">
                        <?php if ($icon_class !== ''): ?>
                            <span class="nav-login"><i class="bi <?= $icon_class ?>"></i></span>
                        <?php endif; ?>
                        <?= $title ?>
                    </a>
                </li>
                <?php break;

        endswitch; ?>
    <?php endforeach; ?>
</ul>
                          
                            <div class="menu-cta d-xl-none">
                                <a class="c1" href="tel:+8801XXXXXXXXX"
                                    ><i class="bi bi-telephone-fill me-1"></i> কল করুন</a
                                >
                                <a class="c2" href="https://wa.me/8801XXXXXXXXX" target="_blank" rel="noopener"
                                    ><i class="bi bi-whatsapp me-1"></i> WhatsApp</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
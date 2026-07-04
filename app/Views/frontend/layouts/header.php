<header id="header" class="header d-flex align-items-center sticky-top">

    <div class="container-fluid container-xl d-flex align-items-center">

        <a href="<?= base_url() ?>" class="logo d-flex align-items-center me-auto">

            <?php if (!empty(website_setting('logo'))) : ?>

                <img src="<?= website_logo(); ?>"
                    alt="<?= website_name(); ?>"
                    style="max-height:60px;">

            <?php endif; ?>

            <h1 class="sitename">

                <?= website_name(); ?>

            </h1>

        </a>

        <nav id="navmenu" class="navmenu">


            <ul>

                <?php foreach (main_menus() as $menu): ?>

                    <?php

                    $children = child_menus($menu['id']);

                    ?>

                    <?php if (count($children) > 0): ?>

                        <li class="dropdown">

                            <a href="#">

                                <span>

                                    <?= esc($menu['menu_name']) ?>

                                </span>

                                <i class="bi bi-chevron-down toggle-dropdown"></i>

                            </a>

                            <ul>

                                <?php foreach ($children as $child): ?>

                                    <li>

                                        <a

                                            href="<?= !empty($child['menu_url'])

                                                        ? base_url($child['menu_url'])

                                                        : base_url($child['menu_slug']) ?>"

                                            target="<?= esc($child['menu_target']) ?>">

                                            <?= esc($child['menu_name']) ?>

                                        </a>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </li>

                    <?php else: ?>

                        <li>

                            <a

                                href="<?= !empty($menu['menu_url'])

                                            ? base_url($menu['menu_url'])

                                            : base_url($menu['menu_slug']) ?>"

                                target="<?= esc($menu['menu_target']) ?>">

                                <?= esc($menu['menu_name']) ?>

                            </a>

                        </li>

                    <?php endif; ?>

                <?php endforeach; ?>

            </ul>


            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

        </nav>

        <a class="btn-getstarted"
            href="<?= base_url('course'); ?>">

            Get Started

        </a>

    </div>

</header>
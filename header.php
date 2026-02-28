<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <?php wp_head(); ?>
</head>

<body <?php body_class('colorscheme-light') ?>>
    <div class="float-container">
        <a id="dark-mode-toggle" class="colorscheme-toggle">
            <i class="fa-solid fa-adjust fa-fw" aria-hidden="true"></i>
        </a>
    </div>
    <main class="wrapper">
        <nav class="navigation">
            <section class="container">
                <a class="navigation-title" href="<?php echo site_url() ?>">
                    Boezi Fabrizio
                </a>
                <input type="checkbox" id="menu-toggle">
                <label class="menu-button float-right" for="menu-toggle">
                    <i class="fa-solid fa-bars fa-fw" aria-hidden="true"></i>
                </label>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'header_menu_location',
                    'menu_class'     => 'navigation-list',
                    'container'      => NULL
                ));
                ?>
            </section>
        </nav>
        <div class="content">

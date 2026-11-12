<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="header">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.3.png') ); ?>" alt="Logo" class="header-logo-img">
        </a>

        <!-- PC用横並びナビゲーション（PC時のみ表示） -->
        <nav class="pc-nav">
            <ul class="pc-nav-list">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
                <li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">GALLERY</a></li>
                <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">ABOUT</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">CONTACT</a></li>
                <li><a href="<?php echo esc_url( home_url( '/tech/' ) ); ?>">TECH</a></li>
            </ul>
        </nav>

        <!-- スマホ用ハンバーガーボタン（スマホ時のみ表示） -->
        <button class="menu-btn js-hamburger" id="menuBtn" aria-label="メニューを開閉">
            <span></span><span></span><span></span>
        </button>
    </header>

    <!-- スマホ用ドロワーナビゲーション -->
    <nav class="nav-drawer" id="navDrawer">
        <ul class="nav-list">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME (TOP)</a></li>
            <li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">GALLERY</a></li>
            <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">ABOUT</a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">CONTACT</a></li>
            <li><a href="<?php echo esc_url( home_url( '/tech/' ) ); ?>">TECH REPORT</a></li>
        </ul>
    </nav>
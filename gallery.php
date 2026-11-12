<?php
/*
Template Name: Gallery Page
*/
get_header(); ?>

    <main class="main-content">
        <h2 class="section-title">GALLERY COLLECTION</h2>
        <!-- スマホ時3行2列(6枚) / PC時3行3列(9枚)に対応 -->
        <div class="gallery-grid-page">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.21.png') ); ?>" alt="Gallery 1" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.4.png') ); ?>" alt="Gallery 2" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.20.png') ); ?>" alt="Gallery 3" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.27.png') ); ?>" alt="Gallery 4" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.23.jpg') ); ?>" alt="Gallery 5" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.30.png') ); ?>" alt="Gallery 6" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.24.png') ); ?>" alt="Gallery 7" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top5.png') ); ?>" alt="Gallery 8" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top.25.png') ); ?>" alt="Gallery 9" loading="lazy">
        </div>
    </main>

    <!-- ▼ script.js の読み込みを追加 ▼ -->
    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>

<?php get_footer(); ?>
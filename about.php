<?php
/*
Template Name: About Page
*/
get_header(); ?>

<main class="main-content">
    <h2 class="section-title">ABOUT & WORKS</h2>
    
    <!-- 上部：動画 -->
    <video src="<?php echo esc_url( get_theme_file_uri('video/top.video.61.mp4') ); ?>" controls playsinline class="about-hero-video"></video>

    <!-- 中部：丸い画像と四角い画像 -->
    <div class="about-row-media">
        <img src="<?php echo esc_url( get_theme_file_uri('img/top.41.png') ); ?>" alt="Circle Icon" class="about-circle-img" loading="lazy">
        <img src="<?php echo esc_url( get_theme_file_uri('img/top.42.png') ); ?>" alt="Square Image" class="about-square-img" loading="lazy">
    </div>

    <!-- 下部：画像グリッド -->
    <div class="about-bottom-grid">
        <img src="<?php echo esc_url( get_theme_file_uri('img/top.1.jpg') ); ?>" alt="Item 1" loading="lazy" style="width:100%; height:120px; object-fit:cover; border-radius:6px;">
        <img src="<?php echo esc_url( get_theme_file_uri('img/top.26.png') ); ?>" alt="Item 2" loading="lazy" style="width:100%; height:120px; object-fit:cover; border-radius:6px;">
        <img src="<?php echo esc_url( get_theme_file_uri('img/top.5.png') ); ?>" alt="Item 3" loading="lazy" style="width:100%; height:120px; object-fit:cover; border-radius:6px;">
    </div>

    <!-- ▼ ダッシュボードの固定ページエディターで入力した文章・画像を出力するエリア ▼ -->
    <?php 
    if ( have_posts() ) : 
        while ( have_posts() ) : the_post(); 
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="post-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php 
        endwhile; 
    endif; 
    ?>
    <!-- ▲ ここまで ▲ -->
</main>

<!-- script.js の読み込みタグ -->
<script src="<?php echo esc_url( get_template_directory_uri() . '/script.js' ); ?>"></script>

<?php get_footer(); ?>
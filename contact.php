<?php
/*
Template Name: Contact Page
*/
get_header(); ?>

    <main class="main-content">
        <h2 class="section-title">CONTACT</h2>
        
        <!-- お問い合わせフォーム -->
         <div class="contact-form">
        <?php echo do_shortcode('[contact-form-7 id="47" title="コンタクトフォーム 1"]'); ?>
         </div>
        <!-- 下部のボタン群（メール・YouTube・お気に入りページ） -->
        <div class="social-icons">
            <!-- 1. メールアドレス -->
            <a href="mailto:sanae1hime1@gmail.com" class="contact-btn">
                お問い合わせ (Email)
            </a>

            <!-- 2. YouTubeチャンネルへのリンク -->
            <a href="https://www.youtube.com/@表裏変常" target="_blank" rel="noopener noreferrer" class="contact-btn">
                YouTube Channel
            </a>

            <!-- 3. お気に入りページ（Gallery）へのリンク -->
            <a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>" class="contact-btn">
                お気に入りページ (Gallery)
            </a>
        </div>
    </main>

    <!-- ▼ script.js の読み込みタグを追加 ▼ -->
    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>

<?php get_footer(); ?>
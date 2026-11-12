<?php get_header(); ?>

    <main class="main-content">
        <!-- キービジュアル動画 -->
        <div class="hero-video-container">
            <video src="<?php echo esc_url( get_theme_file_uri('video/top.video.1.mp4') ); ?>" autoplay muted loop playsinline class="hero-video"></video>
        </div>

        <h2 class="section-title">FEATURED</h2>
        <!-- 画面動画 -->
        <div class="small-video-container">
            <video src="<?php echo esc_url( get_theme_file_uri('video/top.video.60.mp4') ); ?>" controls playsinline class="hero-video"></video>
        </div>

        <!-- スマホ2枚 / PC1行3列画像グリッド -->
        <div class="index-grid">
            <img src="<?php echo esc_url( get_theme_file_uri('img/Keyvisual.png') ); ?>" alt="Image 1" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top6.png') ); ?>" alt="Image 2" loading="lazy">
            <img src="<?php echo esc_url( get_theme_file_uri('img/top7.png') ); ?>" alt="Image 3" loading="lazy">
        </div>

        <!-- ▼ ① 今回の技術紹介を見るボタン ▼ -->
        <div class="tech-button-wrapper">
            <a href="<?php echo esc_url( home_url( '/tech/' ) ); ?>" class="modern-btn">今回の技術紹介を見る</a>
        </div>

        <!-- ▼ ② View more works ボタン ▼ -->
        <div class="view-more-container">
            <a href="<?php echo esc_url( home_url( '/tech/' ) ); ?>" class="view-more-btn">
                <span>View more works</span>
                <span class="arrow-icon">→</span>
            </a>
        </div>
    </main>

    <!-- ▼ ③ OUR JOURNAL 3枚カードセクション ▼ -->
    <section class="journal-section">
        <div class="journal-inner">
            <div class="journal-header">
                <h2>OUR<br>JOURNAL</h2>
            </div>
            
            <div class="journal-grid">
                <!-- 1枚目のカード：技術ページのパート1へ -->
                <a href="<?php echo esc_url( home_url( '/tech/#part1' ) ); ?>" class="journal-card">
                    <div class="card-img-wrapper">
                        <img src="<?php echo esc_url( get_theme_file_uri('img/top6.png') ); ?>" alt="Journal 1" loading="lazy">
                    </div>
                    <span class="card-date">2026.10.15</span>
                </a>

                <!-- 2枚目のカード：技術ページのパート2へ -->
                <a href="<?php echo esc_url( home_url( '/tech/#part2' ) ); ?>" class="journal-card">
                    <div class="card-img-wrapper">
                        <img src="<?php echo esc_url( get_theme_file_uri('img/top7.png') ); ?>" alt="Journal 2" loading="lazy">
                    </div>
                    <span class="card-date">2026.09.24</span>
                </a>

                <!-- 3枚目のカード：技術ページのパート3へ -->
                <a href="<?php echo esc_url( home_url( '/tech/#part3' ) ); ?>" class="journal-card">
                    <div class="card-img-wrapper">
                        <img src="<?php echo esc_url( get_theme_file_uri('img/Keyvisual.png') ); ?>" alt="Journal 3" loading="lazy">
                    </div>
                    <span class="card-date">2026.09.17</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ▼ 修正箇所：ハンバーガーメニュー用の script.js を読み込む ▼ -->
    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>

<?php get_footer(); ?>
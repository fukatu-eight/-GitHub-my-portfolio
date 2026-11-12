<?php
get_header(); ?>

    <main class="main-content" style="background-color: #111; color: #e0e0e0; min-height: 80vh; padding-top: 40px;">
        <div class="tech-container" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
            
            <!-- アーカイブのタイトル（カテゴリー名や日付など） -->
            <header class="archive-header" style="margin-bottom: 40px; text-align: center;">
                <h1 class="section-title" style="font-size: 2rem; color: #fff; display: inline-block; border-left: 4px solid #6366f1; padding-left: 15px; margin-bottom: 10px;">
                    <?php the_archive_title(); ?>
                </h1>
                <?php if ( get_the_archive_description() ) : ?>
                    <div class="archive-description" style="color: #aaa; font-size: 0.95rem; margin-top: 10px;">
                        <?php the_archive_description(); ?>
                    </div>
                <?php endif; ?>
            </header>

            <?php if ( have_posts() ) : ?>
                <!-- 記事一覧のグリッドレイアウト -->
                <div class="index-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 50px;">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: #1a1a1a; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.5); display: flex; flex-direction: column; transition: transform 0.3s ease;">
                            
                            <!-- アイキャッチ画像 -->
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="card-img-wrapper" style="height: 180px; display: block; overflow: hidden;">
                                    <?php the_post_thumbnail('medium', array('style' => 'width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;')); ?>
                                </a>
                            <?php endif; ?>

                            <!-- 記事情報コンテナ -->
                            <div style="padding: 20px; display: flex; flex-direction: column; flex: 1;">
                                <span class="card-date" style="font-size: 0.8rem; color: #00f0ff; margin-bottom: 8px;">
                                    <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
                                </span>
                                
                                <h2 style="font-size: 1.15rem; margin-bottom: 12px; line-height: 1.4;">
                                    <a href="<?php the_permalink(); ?>" style="color: #fff; text-decoration: none; transition: color 0.2s;"><?php the_title(); ?></a>
                                </h2>

                                <div style="color: #aaa; font-size: 0.9rem; line-height: 1.5; margin-top: auto;">
                                    <?php echo wp_trim_words( get_the_excerpt(), 50, '...' ); ?>
                                </div>
                            </div>

                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- ページネーション（ページ送り） -->
                <div class="pagination" style="display: flex; justify-content: center; gap: 10px; margin: 40px 0; color: #00f0ff;">
                    <?php
                    echo paginate_links( array(
                        'prev_text' => __('&laquo; 前へ', 'textdomain'),
                        'next_text' => __('次へ &raquo;', 'textdomain'),
                    ) );
                    ?>
                </div>

            <?php else : ?>
                <div style="text-align: center; padding: 60px 0; color: #aaa;">
                    <p>記事が見つかりませんでした。</p>
                </div>
            <?php endif; ?>

            <!-- ページ下部：HOMEへ戻るボタン -->
            <div style="text-align: center; margin: 50px 0;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="view-more-btn" style="display: inline-block; padding: 12px 28px; background: transparent; border: 1px solid #00f0ff; color: #00f0ff; text-decoration: none; border-radius: 4px; box-shadow: 0 0 10px rgba(0,240,255,0.3); transition: 0.3s;">HOMEに戻る</a>
            </div>

        </div>
    </main>

<?php get_footer(); ?>
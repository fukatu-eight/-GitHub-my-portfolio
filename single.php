<?php
get_header(); ?>

    <main class="main-content" style="background-color: #111; color: #e0e0e0; min-height: 80vh; padding-top: 40px;">
        <div class="tech-container" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
            
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: #1a1a1a; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border-top: 4px solid #6366f1;">
                    
                    <!-- 投稿日とカテゴリー -->
                    <div class="post-meta" style="font-size: 0.85rem; color: #aaa; margin-bottom: 15px; display: flex; gap: 15px;">
                        <span><time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time></span>
                        <span><?php the_category(', '); ?></span>
                    </div>

                    <!-- 記事タイトル -->
                    <h1 class="section-title" style="font-size: 1.8rem; color: #fff; margin-bottom: 25px; border-left: 4px solid #6366f1; padding-left: 12px;">
                        <?php the_title(); ?>
                    </h1>

                    <!-- アイキャッチ画像（設定されている場合のみ表示） -->
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail" style="margin-bottom: 30px; border-radius: 8px; overflow: hidden;">
                            <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; display: block; object-fit: cover;')); ?>
                        </div>
                    <?php endif; ?>

                    <!-- 記事本文 -->
                    <div class="post-content" style="line-height: 1.8; color: #ddd; font-size: 1rem;">
                        <?php the_content(); ?>
                    </div>

                </article>

                <!-- 前後の記事へのリンク（ページャー） -->
                <div class="post-navigation" style="display: flex; justify-content: space-between; margin-top: 40px; padding: 0 10px;">
                    <div class="nav-previous" style="color: #00f0ff;"><?php previous_post_link('%link', '← %title'); ?></div>
                    <div class="nav-next" style="color: #00f0ff;"><?php next_post_link('%link', '%title →'); ?></div>
                </div>

            <?php endwhile; endif; ?>

            <!-- 記事下部：HOMEへ戻るボタン -->
            <div style="text-align: center; margin: 50px 0;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="view-more-btn" style="display: inline-block; padding: 12px 28px; background: transparent; border: 1px solid #00f0ff; color: #00f0ff; text-decoration: none; border-radius: 4px; box-shadow: 0 0 10px rgba(0,240,255,0.3); transition: 0.3s;">HOMEに戻る</a>
            </div>

        </div>
    </main>

<?php get_footer(); ?>
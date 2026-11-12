<?php
get_header(); ?>

    <main class="main-content" style="background-color: #111; color: #e0e0e0; min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px;">
        <div class="tech-container" style="max-width: 600px; width: 100%; text-align: center; background: #1a1a1a; padding: 50px 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border-top: 4px solid #ff5555;">
            
            <!-- 404 エラーコード -->
            <h1 style="font-size: 5rem; color: #ff5555; margin-bottom: 10px; font-weight: bold; letter-spacing: 2px; text-shadow: 0 0 15px rgba(255,85,85,0.4);">404</h1>
            
            <!-- サブタイトル -->
            <h2 class="section-title" style="font-size: 1.5rem; color: #fff; margin-bottom: 20px; border-left: none; padding-left: 0; justify-content: center;">
                PAGE NOT FOUND
            </h2>

            <!-- エラーメッセージ -->
            <p style="color: #aaa; font-size: 1rem; line-height: 1.6; margin-bottom: 40px;">
                お探しのページは見つからなかったか、削除された可能性があります。<br>
                URLをご確認いただくか、下のボタンからトップページへお戻りください。
            </p>

            <!-- 検索フォーム -->
            <div style="margin-bottom: 30px;">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; gap: 10px; max-width: 400px; margin: 0 auto;">
                    <input type="search" placeholder="サイト内を検索..." value="<?php echo get_search_query(); ?>" name="s" style="flex: 1; padding: 12px; background: #262626; border: 1px solid #333; border-radius: 4px; color: #fff; font-size: 0.95rem;">
                    <button type="submit" style="background: #00f0ff; color: #111; padding: 12px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: 0.2s; box-shadow: 0 0 8px rgba(0,240,255,0.3);">検索</button>
                </form>
            </div>

            <!-- HOMEへ戻るボタン -->
            <div>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="view-more-btn" style="display: inline-block; padding: 12px 28px; background: transparent; border: 1px solid #00f0ff; color: #00f0ff; text-decoration: none; border-radius: 4px; box-shadow: 0 0 10px rgba(0,240,255,0.3); transition: 0.3s;">
                    <span>HOMEに戻る</span>
                </a>
            </div>

        </div>
    </main>

<?php get_footer(); ?>
<?php
/*
Template Name: Tech Index Page
*/
get_header(); ?>

    <div class="main-content" style="background-color: #f8fafc; color: #1e293b; width: 100%; min-height: 100vh; padding-top: 20px;">
        <div class="tech-container" style="max-width: 960px; margin: 40px auto; padding: 0 20px;">

            <!-- PART 1: HTML & CSS 版 -->
            <section class="tech-section" id="part1">
                <div class="tech-page-section" style="background: #ffffff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 50px; border-top: 5px solid #6366f1;">
                    <h2 style="color: #4f46e5; border-bottom: 2px solid #e0e7ff; padding-bottom: 12px; margin-top: 0; font-size: 1.5rem;">
                        1. HTML & CSS 版：リアル立体ホバーボタン技術
                    </h2>
                    
                    <div class="top-stage-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: center; margin: 25px 0;">
                        <div class="screenshot-box" style="background: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 15px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【実装時のスクリーンショット】</p>
                            <img src="<?php echo esc_url( get_theme_file_uri('img/Keyvisual.png') ); ?>" alt="HTML/CSSボタンのスクリーンショット" loading="lazy" style="max-width: 100%; height: auto; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                        <div class="interactive-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 30px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【リアル立体ボタンを体感】</p>
                            <button class="real-3d-btn" onclick="alert('HTML/CSSによる立体ボタンです！');" style="display: inline-block; padding: 16px 36px; font-size: 1.1rem; font-weight: bold; color: #ffffff; background: linear-gradient(145deg, #6366f1, #4f46e5); border-radius: 50px; text-decoration: none; box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4), inset 0 2px 3px rgba(255, 255, 255, 0.4), inset 0 -3px 4px rgba(0, 0, 0, 0.2); border: none; cursor: pointer;">HTML/CSS ボタン</button>
                        </div>
                    </div>

                    <h3 style="font-size: 1.2rem; color: #1e293b; margin-top: 30px;">【中段】コードと仕組みの解説</h3>
                    <p style="color: #475569; line-height: 1.6;">影（box-shadow）を二重に設定することで、物理的な立体感を生み出しています。</p>
                    <pre class="code-box" style="background: #1e1e24; color: #d4d4d4; padding: 20px; border-radius: 8px; overflow-x: auto; font-family: monospace; font-size: 0.9rem; line-height: 1.5; margin: 15px 0;"><code>.real-3d-btn {
    background: linear-gradient(145deg, #6366f1, #4f46e5);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4), <span style="color: #4ec9b0;">inset 0 2px 3px rgba(255,255,255,0.4)</span>;
    transition: all 0.2s ease;
}
.real-3d-btn:hover { transform: translateY(-3px); }
.real-3d-btn:active { transform: translateY(1px); }</code></pre>

                    <div class="tech-notes" style="background: #fdf4ff; border-left: 4px solid #d946ef; padding: 20px; border-radius: 0 8px 8px 0; margin-top: 25px;">
                        <h4 style="margin-top: 0; color: #c026d3;">【下段】課題・特徴解説</h4>
                        <p style="color: #4a5568; margin-bottom: 0; line-height: 1.6;"><strong>特徴：</strong>JSを使わずCSSの擬似クラスだけで完結するため、動作が軽量でモバイル端末でもサクサク動きます。<br><strong>課題：</strong>複雑なアニメーションや連鎖演出はCSS単体では難しいため、JSでの拡張が必要です。</p>
                    </div>
                </div>
            </section>

            <!-- PART 2: JavaScript 版 -->
            <section class="tech-section" id="part2">
                <div class="tech-page-section" style="background: #ffffff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 50px; border-top: 5px solid #10b981;">
                    <h2 style="color: #059669; border-bottom: 2px solid #e0e7ff; padding-bottom: 12px; margin-top: 0; font-size: 1.5rem;">
                        2. JavaScript 版：動的エフェクト付きボタン
                    </h2>
                    
                    <div class="top-stage-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: center; margin: 25px 0;">
                        <div class="screenshot-box" style="background: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 15px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【実装時のスクリーンショット】</p>
                            <img src="<?php echo esc_url( get_theme_file_uri('img/top6.png') ); ?>" alt="JavaScriptボタンのスクリーンショット" loading="lazy" style="max-width: 100%; height: auto; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                        <div class="interactive-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 30px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【JS動的エフェクトボタンを体感】</p>
                            <button class="real-3d-btn" id="jsBtn" style="display: inline-block; padding: 16px 36px; font-size: 1.1rem; font-weight: bold; color: #ffffff; background: linear-gradient(145deg, #10b981, #059669); border-radius: 50px; text-decoration: none; box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4), inset 0 2px 3px rgba(255, 255, 255, 0.4), inset 0 -3px 4px rgba(0, 0, 0, 0.2); border: none; cursor: pointer;">JSエフェクトボタン</button>
                        </div>
                    </div>

                    <h3 style="font-size: 1.2rem; color: #1e293b; margin-top: 30px;">【中段】JavaScript コード解説</h3>
                    <p style="color: #475569; line-height: 1.6;">クリックした瞬間にクラスを付与し、JS側でアニメーションを動的に制御するアプローチです。</p>
                    <pre class="code-box" style="background: #1e1e24; color: #d4d4d4; padding: 20px; border-radius: 8px; overflow-x: auto; font-family: monospace; font-size: 0.9rem; line-height: 1.5; margin: 15px 0;"><code>const jsBtn = document.getElementById('jsBtn');
jsBtn.addEventListener('click', function() {
    this.style.transform = 'scale(0.95)';
    setTimeout(() => {
        this.style.transform = 'translateY(-3px)';
        alert('JavaScriptによる動的イベント発火！');
    }, 150);
});</code></pre>

                    <div class="tech-notes" style="background: #ecfdf5; border-left: 4px solid #10b981; padding: 20px; border-radius: 0 8px 8px 0; margin-top: 25px;">
                        <h4 style="margin-top: 0; color: #047857;">【下段】課題・特徴解説</h4>
                        <p style="color: #4a5568; margin-bottom: 0; line-height: 1.6;"><strong>特徴：</strong>JSを使わずCSSの擬似クラスだけで完結するため、動作が軽量でモバイル端末でもサクサク動きます。<br><strong>課題：</strong>複雑なアニメーションや連鎖演出はCSS単体では難しいため、JSでの拡張が必要です。</p>
                    </div>
                </div>
            </section>

            <!-- PART 3: jQuery 版 -->
            <section class="tech-section" id="part3">
                <div class="tech-page-section" style="background: #ffffff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 50px; border-top: 5px solid #f59e0b;">
                    <h2 style="color: #d97706; border-bottom: 2px solid #e0e7ff; padding-bottom: 12px; margin-top: 0; font-size: 1.5rem;">
                        3. jQuery 版：リッチなアニメーションボタン
                    </h2>
                    
                    <div class="top-stage-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: center; margin: 25px 0;">
                        <div class="screenshot-box" style="background: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 15px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【実装時のスクリーンショット】</p>
                            <img src="<?php echo esc_url( get_theme_file_uri('img/top7.png') ); ?>" alt="jQueryボタンのスクリーンショット" loading="lazy" style="max-width: 100%; height: auto; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                        <div class="interactive-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 30px; text-align: center;">
                            <p style="font-size: 0.85rem; color: #64748b; margin-top:0;">【jQueryリッチボタンを体感】</p>
                            <button class="real-3d-btn" id="jqBtn" style="display: inline-block; padding: 16px 36px; font-size: 1.1rem; font-weight: bold; color: #ffffff; background: linear-gradient(145deg, #f59e0b, #d97706); border-radius: 50px; text-decoration: none; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4), inset 0 2px 3px rgba(255, 255, 255, 0.4), inset 0 -3px 4px rgba(0, 0, 0, 0.2); border: none; cursor: pointer;">jQueryリッチボタン</button>
                        </div>
                    </div>

                    <h3 style="font-size: 1.2rem; color: #1e293b; margin-top: 30px;">【中段】jQuery コード解説</h3>
                    <p style="color: #475569; line-height: 1.6;">短い記述で、フェードや連続したアニメーションを美しく手軽に実装できます。</p>
                    <pre class="code-box" style="background: #1e1e24; color: #d4d4d4; padding: 20px; border-radius: 8px; overflow-x: auto; font-family: monospace; font-size: 0.9rem; line-height: 1.5; margin: 15px 0;"><code>$('#jqBtn').on('click', function() {
    $(this).fadeOut(150).fadeIn(150, function() {
        alert('jQueryによるリッチなアニメーション完了！');
    });
});</code></pre>

                    <div class="tech-notes" style="background: #fffbeb; border-left: 4px solid #f59e0b; padding: 20px; border-radius: 0 8px 8px 0; margin-top: 25px;">
                        <h4 style="margin-top: 0; color: #b45309;">【下段】課題・特徴解説</h4>
                        <p style="color: #4a5568; margin-bottom: 0; line-height: 1.6;"><strong>特徴：</strong>少ないコード量で直感的にリッチな動きを作れるため、発表用やスピード開発で強力です。<br><strong>課題：</strong>外部ライブラリ（jQuery本体）の読み込みが必須となります。</p>
                    </div>
                </div>
            </section>

            <!-- ページ下部：HOMEへ戻るボタン -->
            <div style="text-align: center; margin: 60px 0;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="real-3d-btn">すべての技術紹介を終えて HOMEに戻る</a>
            </div>

        </div>
    </div>

    <!-- ページ固有のインタラクション（JS版・jQuery版ボタン） -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // JS版ボタンのアクション
            const jsBtn = document.getElementById('jsBtn');
            if (jsBtn) {
                jsBtn.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'translateY(-3px)';
                        alert('JavaScriptによる動的イベント発火！');
                    }, 150);
                });
            }

            // jQuery版ボタンのアクション
            if (typeof jQuery !== 'undefined') {
                jQuery('#jqBtn').on('click', function() {
                    jQuery(this).fadeOut(150).fadeIn(150, function() {
                        alert('jQueryによるリッチなアニメーション完了！');
                    });
                });
            }
        });
    </script>

    <!-- 外部スクリプト（script.js）の読み込み -->
    <script src="<?php echo get_template_directory_uri(); ?>/script.js"></script>

<?php get_footer(); ?>
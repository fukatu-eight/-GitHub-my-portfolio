<?php
/**
 * My Portfolio Theme Functions
 */

// 1. テーマのセットアップと基本機能の有効化
function my_portfolio_setup() {
    // タイトルタグを自動生成
    add_theme_support('title-tag');
    // アイキャッチ画像を有効化
    add_theme_support('post-thumbnails');
    // HTML5マークアップをサポート
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'my_portfolio_setup');

// 2. CSSとJavaScript（スクリプト）の正確な読み込み設定
function my_portfolio_scripts() {
    // メインのスタイルシート（style.css）を読み込み
    wp_enqueue_style('my-portfolio-style', get_stylesheet_uri());

    // ハンバーガーメニュー等のスクリプト（script.js）を読み込み
    wp_enqueue_script('jquery');
    wp_enqueue_script(
        'my-portfolio-script', 
        get_theme_file_uri('script.js'), 
        array('jquery'), 
        '1.0.0', 
        true
    );
}
add_action('wp_enqueue_scripts', 'my_portfolio_scripts');
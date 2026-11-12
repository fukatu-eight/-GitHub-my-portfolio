document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menuBtn');
    const navDrawer = document.getElementById('navDrawer');

    if (menuBtn && navDrawer) {
        // ハンバーガーボタンをクリックしたときの開閉処理
        menuBtn.addEventListener('click', () => {
            menuBtn.classList.toggle('active');
            navDrawer.classList.toggle('open');
        });

        // ドロワー内のリンクをクリックしたときにメニューを自動で閉じる
        const navLinks = navDrawer.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                menuBtn.classList.remove('active');
                navDrawer.classList.remove('open');
            });
        });

        // 画面サイズがPC（769px以上）にリサイズされた際、スマホ用ドロワーが開いたままになるのを防ぐ安全装置
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                menuBtn.classList.remove('active');
                navDrawer.classList.remove('open');
            }
        });
    }
});
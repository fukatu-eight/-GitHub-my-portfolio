document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.querySelector('.js-hamburger');
    const navDrawer = document.getElementById('navDrawer');

    if (menuBtn && navDrawer) {
        menuBtn.addEventListener('click', function() {
            // ボタンとメニューに 'active' クラスを切り替える
            menuBtn.classList.toggle('active');
            navDrawer.classList.toggle('active');
        });
    }
});
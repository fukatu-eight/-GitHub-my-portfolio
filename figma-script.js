document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menuBtn');
    const navDrawer = document.getElementById('navDrawer');

    if (menuBtn && navDrawer) {
        menuBtn.addEventListener('click', () => {
            menuBtn.classList.toggle('active');
            navDrawer.classList.toggle('open');
        });

        const navLinks = navDrawer.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                menuBtn.classList.remove('active');
                navDrawer.classList.remove('open');
            });
        });
    }
});
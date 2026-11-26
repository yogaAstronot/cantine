 const btnMenu = document.getElementById('btn-menu');
        const menuHp = document.getElementById('menu-hp');

        btnMenu.addEventListener('click', () => {
            const terbuka = menuHp.classList.toggle('hidden') === false;
            btnMenu.setAttribute('aria-expanded', terbuka);
        });
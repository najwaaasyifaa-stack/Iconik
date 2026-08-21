document.addEventListener('DOMContentLoaded', () => {

    const menuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuButton && mobileMenu) {

        menuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
            });

        });
    }


    const searchInput = document.getElementById('landingSearch');

    if (searchInput) {

        searchInput.addEventListener('keydown', (event) => {

            if (event.key === 'Enter') {

                const keyword = searchInput.value.trim();

                if (keyword !== '') {

                    const features = document.getElementById('features');

                    if (features) {
                        features.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }

                }

            }

        });

    }

});
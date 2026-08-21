document.addEventListener('DOMContentLoaded', () => {

    // =================================================
    // SEARCH
    // =================================================

    const searchInput = document.getElementById('searchEmployee');
    const employeeBody = document.getElementById('employeeBody');

    searchInput?.addEventListener('input', () => {

        const keyword = searchInput.value
            .toLowerCase()
            .trim();

        const rows = employeeBody?.querySelectorAll('tr') ?? [];

        rows.forEach(row => {

            const text = row.textContent.toLowerCase();

            row.style.display =
                text.includes(keyword)
                    ? ''
                    : 'none';

        });

    });


    // =================================================
    // MODAL
    // =================================================

    const modal = document.getElementById('employeeModal');
    const btnTambah = document.getElementById('btnTambah');
    const closeModal = document.getElementById('closeModal');
    const cancelModal = document.getElementById('cancelModal');


    // BUKA MODAL

    btnTambah?.addEventListener('click', () => {

        modal?.classList.add('show');

        modal?.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');

    });


    // FUNGSI TUTUP

    const hideModal = () => {

        modal?.classList.remove('show');

        modal?.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('modal-open');

    };


    // TOMBOL X

    closeModal?.addEventListener('click', hideModal);


    // TOMBOL BATAL

    cancelModal?.addEventListener('click', hideModal);


    // KLIK AREA GELAP

    modal?.addEventListener('click', (event) => {

        if (event.target === modal) {
            hideModal();
        }

    });


    // ESCAPE

    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape') {
            hideModal();
        }

    });

});
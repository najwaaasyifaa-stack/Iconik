/* =====================================================
   SETTINGS PAGE
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const saveButton = document.getElementById('saveSettings');
    const resetButton = document.getElementById('resetSettings');

    const companyName = document.getElementById('companyName');
    const companyEmail = document.getElementById('companyEmail');
    const companyPhone = document.getElementById('companyPhone');
    const companyAddress = document.getElementById('companyAddress');

    const notificationToggle =
        document.getElementById('notificationToggle');

    const deleteConfirmToggle =
        document.getElementById('deleteConfirmToggle');


    /* =================================================
       SIMPAN PENGATURAN
    ================================================= */

    if (saveButton) {

        saveButton.addEventListener('click', function () {

            const settings = {
                companyName: companyName?.value || '',
                companyEmail: companyEmail?.value || '',
                companyPhone: companyPhone?.value || '',
                companyAddress: companyAddress?.value || '',
                notification: notificationToggle?.checked || false,
                deleteConfirmation: deleteConfirmToggle?.checked || false
            };

            localStorage.setItem(
                'iconikSettings',
                JSON.stringify(settings)
            );

            alert('Pengaturan berhasil disimpan.');
        });

    }


    /* =================================================
       RESET PENGATURAN
    ================================================= */

    if (resetButton) {

        resetButton.addEventListener('click', function () {

            const confirmed = confirm(
                'Apakah kamu yakin ingin mengembalikan pengaturan ke nilai awal?'
            );

            if (!confirmed) {
                return;
            }

            if (companyName) {
                companyName.value = 'ICONIK';
            }

            if (companyEmail) {
                companyEmail.value = 'admin@iconik.com';
            }

            if (companyPhone) {
                companyPhone.value = '021-12345678';
            }

            if (companyAddress) {
                companyAddress.value = 'Jakarta, Indonesia';
            }

            if (notificationToggle) {
                notificationToggle.checked = true;
            }

            if (deleteConfirmToggle) {
                deleteConfirmToggle.checked = true;
            }

            localStorage.removeItem('iconikSettings');

            alert('Pengaturan berhasil direset.');
        });

    }


    /* =================================================
       LOAD PENGATURAN
    ================================================= */

    const savedSettings =
        localStorage.getItem('iconikSettings');

    if (savedSettings) {

        try {

            const settings =
                JSON.parse(savedSettings);

            if (companyName && settings.companyName !== undefined) {
                companyName.value = settings.companyName;
            }

            if (companyEmail && settings.companyEmail !== undefined) {
                companyEmail.value = settings.companyEmail;
            }

            if (companyPhone && settings.companyPhone !== undefined) {
                companyPhone.value = settings.companyPhone;
            }

            if (companyAddress && settings.companyAddress !== undefined) {
                companyAddress.value = settings.companyAddress;
            }

            if (
                notificationToggle &&
                settings.notification !== undefined
            ) {
                notificationToggle.checked =
                    settings.notification;
            }

            if (
                deleteConfirmToggle &&
                settings.deleteConfirmation !== undefined
            ) {
                deleteConfirmToggle.checked =
                    settings.deleteConfirmation;
            }

        } catch (error) {

            console.error(
                'Gagal membaca pengaturan:',
                error
            );

        }

    }

});
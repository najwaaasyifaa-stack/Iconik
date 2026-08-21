document.addEventListener('DOMContentLoaded', () => {

    const search = document.getElementById('reportSearch');
    const division = document.getElementById('reportDivision');
    const tbody = document.getElementById('reportBody');

    if (!tbody) {
        return;
    }

    function filterReports() {

        const keyword = search?.value.toLowerCase() || '';
        const selectedDivision = division?.value.toLowerCase() || '';

        const rows = tbody.querySelectorAll('tr');

        rows.forEach(row => {

            const text = row.textContent.toLowerCase();

            const matchesSearch =
                text.includes(keyword);

            const matchesDivision =
                !selectedDivision ||
                text.includes(selectedDivision);

            row.style.display =
                matchesSearch && matchesDivision
                    ? ''
                    : 'none';

        });
    }

    search?.addEventListener('input', filterReports);

    division?.addEventListener('change', filterReports);

});
import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {

    const searchInput = document.getElementById("searchEmployee");

    if (!searchInput) return;

    searchInput.addEventListener("keyup", () => {

        const keyword = searchInput.value.toLowerCase();

        const rows = document.querySelectorAll("#employeeBody tr");

        rows.forEach((row) => {

            const nama = row.cells[0].textContent.toLowerCase();
            const divisi = row.cells[1].textContent.toLowerCase();

            if (
                nama.includes(keyword) ||
                divisi.includes(keyword)
            ) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });

});
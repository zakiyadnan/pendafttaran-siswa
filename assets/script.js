// Validasi form sebelum submit
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            const inputs = form.querySelectorAll("input, textarea, select");
            let valid = true;

            inputs.forEach(function (input) {
                if (input.hasAttribute("required") && input.value.trim() === "") {
                    alert("Semua field wajib diisi!");
                    input.focus();
                    valid = false;
                    e.preventDefault();
                    return false;
                }
            });

            if (!valid) {
                e.preventDefault();
            }
        });
    }

    // Konfirmasi saat menghapus data
    const hapusLinks = document.querySelectorAll('a[href*="hapus.php"]');
    hapusLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const yakin = confirm("Apakah Anda yakin ingin menghapus data ini?");
            if (!yakin) {
                e.preventDefault();
            }
        });
    });
});

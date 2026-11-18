// Tutup alert otomatis setelah 4 detik
document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () { el.remove(); }, 4000);
});

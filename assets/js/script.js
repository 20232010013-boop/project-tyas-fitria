document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                event.preventDefault();
            }
        });
    });
});

window.RasaLoka = (function () {
    var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        didOpen: function (toast) {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    function toast(icon, title) {
        Toast.fire({ icon: icon, title: title });
    }

    function konfirmasiHapus(form) {
        var nama = form.dataset.nama || 'data ini';
        Swal.fire({
            title: 'Hapus data?',
            html: 'Data <b>' + $('<div>').text(nama).html() + '</b> akan dihapus permanen beserta gambarnya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-trash3 me-1"></i> Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#e03131',
            cancelButtonColor: '#868e96',
            reverseButtons: true,
            focusCancel: true
        }).then(function (hasil) {
            if (hasil.isConfirmed) {
                form.submit();
            }
        });
    }

    return { toast: toast, konfirmasiHapus: konfirmasiHapus };
})();

$(function () {
    $('[data-sidebar-toggle]').on('click', function () {
        $('#sidebar').toggleClass('show');
        $('.sidebar-backdrop').toggleClass('show');
    });

    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        RasaLoka.konfirmasiHapus(this);
    });

    $('.form-logout').on('submit', function (e) {
        var form = this;
        e.preventDefault();
        Swal.fire({
            title: 'Keluar dari panel admin?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, keluar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#e8590c',
            cancelButtonColor: '#868e96',
            reverseButtons: true
        }).then(function (hasil) {
            if (hasil.isConfirmed) {
                form.submit();
            }
        });
    });

    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this);
    });
});

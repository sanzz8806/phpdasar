$(document).ready(function() {

    // 1. Live Search AJAX
    $('#tombol-cari').hide();

    $('#keyword').on('keyup', function() {
        $('.loading').show();

        $.get('ajax/mahasiswa.php?keyword=' + $('#keyword').val(), function(data) {
            $('#container').html(data);
            $('.loading').hide();
        });
    });

    // 2. Konfirmasi Logout (Ditaruh sejajar/di luar event keyup)
    $('.tombol-logout').on('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Sesi Anda saat ini akan diakhiri.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e53e3e',
            cancelButtonColor: '#4a5568',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php';
            }
        });
    });

});

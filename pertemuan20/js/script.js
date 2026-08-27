$(document).ready(function() {

    // Menyembunyikan tombol cari (ID disesuaikan jadi #tombol-Cari)
    $('#tombol-Cari').hide();

    // Event saat keyword diketik (diperbaiki dari #keywoord jadi #keyword)
    $('#keyword').on('keyup', function() {
        $('.loading').show();
        // $('#container').load('ajax/mahasiswa.php?keyword=' + $('#keyword').val());

    $.get('ajax/mahasiswa.php?keyword=' + $('#keyword').val(), function(data) {

    $('#container').html(data);
   
    $('.loading').hide();
   
});

});
});
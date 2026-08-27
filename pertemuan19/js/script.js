var keyword = document.getElementById('keyword');
var tombolcari = document.getElementById('tombol-cari');
var container = document.getElementById('container');

keyword.addEventListener('keyup', function() {

    var xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function() {
        // Perhatikan kapitalisasi readyState dan status
        if (xhr.readyState == 4 && xhr.status == 200) {
            container.innerHTML = xhr.responseText;
        }
    }

    xhr.open('GET', 'ajax/mahasiswa.php?keyword=' + keyword.ariaValueMax,true);
    xhr.send();
}); 
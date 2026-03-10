<?php
include 'system.php'; //include = mencegah applikasi jalan jika ada error
?>
<?php
//require = mau error atau tidak akan tetap jalan
?>
<html>
    <head>
        <title>Luas Segitiga</title>

    </head>
    <body>
        <h1>Alas = <?= cek_data("alas");?> </h1>
        <h1>Tinggi = <?= cek_data("tinggi");?> </h1>
        <h1>Hasil = <?= luas_segitiga("alas","tinggi");?> </h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan alas</label>
            <input type="number" name="alas">
            <br>
            <label>Masukkan tinggi</label>
            <input type="number" name="tinggi">
            <br>
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>Kembali</button>
        </a>
    </body>
</html>
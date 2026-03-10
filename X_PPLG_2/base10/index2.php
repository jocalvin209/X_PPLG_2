<?php
include 'system.php'; //include = mencegah applikasi jalan jika ada error
?>
<?php
//require = mau error atau tidak akan tetap jalan
?>
<html>
    <head>
        <title>Luas Persegi</title>

    </head>
    <body>
        <h1>Sisi = <?= cek_data("sisi");?> </h1>
        <h1>Hasil = <?= luas_persegi("sisi");?></h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan sisi</label>
            <input type="number" name="sisi">
            <br>
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>Kembali</button>
        </a>
    </body>
</html>
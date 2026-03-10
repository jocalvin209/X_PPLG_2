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
        <h1>Jari-jari = <?= cek_data("jari-jari");?> </h1>
        <h1>Hasil = <?= luas_lingkaran("jari-jari");?> </h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan jari-jari</label>
            <input type="number" name="jari-jari">
            <br>
            <input type="submit" value="Hasil">
        </form>
        <a href="index.php">
            <button>Kembali</button>
        </a>
    </body>
</html>
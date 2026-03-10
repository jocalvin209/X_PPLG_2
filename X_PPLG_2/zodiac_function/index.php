<?php
include 'setingan.php';
?>
<html>
    <head>
        <title>zodiak</title>
    </head>
    <body>
        <!-- zodiak -->
        <!-- Aries = 21 Maret - 19 April -->
        <!-- Taurus = 20 April - 20 Mei -->
        <!-- Gemini = 21 Mei - 20 Juni -->
        <!-- Cancer = 21 Juni - 22 Juli -->
        <!-- Leo = 23 Juli - 22 Agustus -->
        <!-- Virgo = 23 Agustus - 22 September -->
        <!-- Libra = 23 September - 22 Oktober    -->
        <!-- Scorpio = 23 Oktober - 21 November -->
        <!-- Sagitarius = 22 November - 21 Desember       -->
        <!-- Capricorn = 22 Desember - 19 Januari     -->
        <!-- Aquarius = 20 Januari - 18 Februari -->
        <!-- Pisces = 19 Februari - 20 Maret -->
        <h1>cek zodiak berdasarkan tanggal dan bulan</h1>
        <h1>zodiak :</h1>
        <hr>
        <form action="" method="get">
            <label>bulan</label>
            <select name="bulan">
                <option value="1">Januari</option>
                <option value="2">Februari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            <br>
            <label>tanggal</label>
            <input type="number" name="tgl">
            <input type="submit" value="cek zodiak">
        </form>
        <a href="index.php"></a>
        <button>bersihkan</button>
    </body>
</html>
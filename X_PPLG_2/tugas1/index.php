<?php
include 'kalkulasi copy.php';
?>
<html>
    <head>
        <title>Konversi Suhu</title>
    </head>
    <body>
        <h1>Celcius= <?php echo $c; ?><span>C</span></h1>
        <h1>Fahrenheit= <?php echo $f; ?><span>F</span></h1>
        <h1>Kelvin= <?php echo $k; ?><span>K</span></h1>
        <h1>Reamur= <?php echo $r; ?><span>R</span></h1>
        <form action="" method="get">
            <label>Celcius</label>
            <input type="number" name="celsius">
            <input type="submit" name="hitung" value="Hitung_C">
            <br>
            <label>Fahrenheit</label>
            <input type="number" name="fahrenheit">
            <input type="submit" name="hitung" value="Hitung_F">
            <br>
            <label>Kelvin</label>
            <input type="number" name="kelvin">
            <input type="submit" name="hitung" value="Hitung_K">
            <br>
            <label>Reamur</label>
            <input type="number" name="reamur">
            <input type="submit" name="hitung" value="Hitung_R">
        </form>
        <a href="index.php">
            <button>Bersihkan</button>
        </a>
    </body>
</html>
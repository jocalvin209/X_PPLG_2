<?php
function hitung($data1){
    if(isset($_GET[$data1]) == true){
        if ($_GET[$data1] == null){
            return "tombol sudah di klik, tapi anda belum isi";
        }
        else{
            return $_GET[$data1];
        }
    }
    else{
        return "anda belum mengisi dan klik tombol";
    }
}
?>
<html>
    <head>
        <title>Calculator</title>
    </head>
    <body>
        <h1>
        <?php
        echo hitung('angka1');
        ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>Angka Pertama</label>
            <input type="number" name="angka1">
            <input type="submit" value="Cek Angka">
        </form>
    </body>
</html>
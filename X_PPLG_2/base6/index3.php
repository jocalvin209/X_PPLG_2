<?php
//function
function box($a){
    echo $a;
}
//$data = parameter mengambil data dari luar
function tampil($data){
    //isset = berguna untuk memastikan apakah sudah ada datanya atau belum
    // $_GET[$data] = manggil data dari form dengan metode get
    if (isset($_GET[$data]) == true){
        echo $_GET[$data];
    }
    else{
        echo "Kata Tidak Ada😍😍😍😍";
    }
}

?>
<html>
    <head>
        <title>function</title>
    </head>
    <body>
        <h1>
            <?php
            tampil('kata');
            ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>Masukkan kata</label>
            <input type="text" name="kata">
            <input type="submit" name="kirim">
        </form>
    </body>
</html>
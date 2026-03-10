<?php include 'system.php' ?>
<html>
    <head>
        <title>Aplikasi Kasir</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Tambah Barang</h1>
        <form action="" method="GET">
            <label>Barang</label>
            <input type="text" name="barang">
            <br>
            <label>Harga Barang</label>
            <input type="number" name="harga_barang">
            <br>
            <label>Harga Jual</label>
            <input type="number" name="harga_jual">
            <br>
            <label>Stok</label>
            <input type="number" name="stok">
            <br>
            <input type="submit" name="dor" value="Tambah">
        </form>
        <hr>
        <h1>Daftar Barang</h1>
        <table border="1">
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Harga Barang</th>
                <th>Harga Jual</th>
                <th>Stok</th>
            </tr>
            <?php 
            $num = 1;
            foreach(tampil() as $data){
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $data['barang']; ?></td>
                <td><?= $data['harga_barang']; ?></td>
                <td><?= $data['harga_jual']; ?></td>
                <td><?= $data['stok'];?></td>
            </tr>
            <?php
                $num++;
            }
            ?>
        </table>
        
    </body>
</html>
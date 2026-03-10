<?php
function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "aplikasi"
    );
    return $koneksi;
}
function Tambah($data1,$data2,$data3,$data4){
    $cari_sama = "SELECT * FROM pos where barang = '$data1'";
    $data_barang_yang_sama = mysqli_query(db(), $cari_sama);
    $x = mysqli_fetch_assoc($data_barang_yang_sama);
    if($x['barang'] == $data1 ){
        $query = "UPDATE pos SET stok = stok + '$data4'  WHERE barang = '$data1'";
        mysqli_query(db(), $query);
    }
    else{
        $query = "INSERT INTO pos VALUES(NULL,'$data1','$data2','$data3','$data4')";
        mysqli_query(db(), $query);
    }
?>
<script>
    alert("Data telah ditambahkan!");
    location.href="index.php";
</script>
<?php
}
function cek_data($data){
    if(isset($_GET[$data])){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}
function tampil(){
    $query = "SELECT * FROM pos";
    $source = mysqli_query(db(), $query);
    return $source;
}
if (cek_data("dor") == "Tambah"){
    Tambah(
        cek_data("barang"),
        cek_data("harga_barang"),
        cek_data("harga_jual"),
        cek_data("stok")
        );
}
?>
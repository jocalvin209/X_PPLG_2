<?php
session_start(); //selalu dipake tiap sesion
//jika seson kunci adalah kosong
if(isset($_SESSION) == TRUE){
    header("Location:../index.php?status=imigran");
    if($_SESSION["kunci"] == "kosong"){
        header("Location:../index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <h2>Dashboard</h2>
</body>
</html>
<?php
function best_moment(){
    echo "bisa meracik bumbu";
}
function best_of_month($bulan){
    echo $bulan, " adalah bulan terbaik";
}
//param bisa lebih dari satu
function tambah($a,$b){
    echo $a,"+",$b,"=",($a+$b);
}
?>
<html>
    <head>
        <title>Function aja</title>
    </head>
    <body>
        <h1><?php best_moment();?></h1>
        <h1><?php best_of_month("juni ");?></h1>
        <h1><?php tambah(1,2);?></h1>
    </body>
</html>
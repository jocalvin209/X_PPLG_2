<?php
//  super global variable
// $_GET['nama input'] = ambil dari get
// $_POST['nama input'] = ambli dari post
// shorthand if else:
$umur = 17
if ($umur < 18){
    echo "tidak dapat ktp"
}
else{
    echo "dapat ktp"
}
// shorthand if else
$ya = ($umur < 18) ? "tidak dapat ktp" : "dapat ktp";
echo $ya
?>
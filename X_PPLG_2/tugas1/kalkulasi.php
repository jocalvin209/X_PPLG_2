<?php
$c = 0; $f = 32x; $k = 273.15; $r = 0;

if (isset($_GET['hitung'])) {
    if (!empty($_GET['celsius'])) {
        $c = $_GET['celsius'];
        $f = ($c * 9/5) + 32;
        $k = $c + 273.15;
        $r = $c * 4/5;
    }
    elseif (!empty($_GET['fahrenheit'])) {
        $f = $_GET['fahrenheit'];
        $c = ($f - 32) * 5/9;
        $k = $c + 273.15;
        $r = $c * 4/5;
    }
    elseif (!empty($_GET['kelvin'])) {
        $k = $_GET['kelvin'];
        $c = $k - 273.15;
        $f = ($c * 9/5) + 32;
        $r = $c * 4/5;
    }
    elseif (!empty($_GET['reamur'])) {
        $r = $_GET['reamur'];
        $c = $r * 5/4;
        $f = ($c * 9/5) + 32;
        $k = $c + 273.15;
    }
}
?>
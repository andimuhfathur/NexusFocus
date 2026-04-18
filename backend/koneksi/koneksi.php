<?php 
$koneksi = mysqli_connect('127.0.0.1', 'root', '', 'nexusFocus');

if(!$koneksi){
    echo("Koneksi Database gagal");
    die("Koneksi gagal" . mysqli_connect_error());
}

?>
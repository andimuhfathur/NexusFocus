<?php
session_start();
include '../koneksi/koneksi.php';


if($_SERVER["REQUEST_METHOD"] == 'POST'){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);


    $sql = "insert into user (id_user, username, email, password, tanggalDaftar) values ('','$username', '$email', '$password', CURRENT_DATE())";

    if(!$sql){
        echo "data kosong";
    } 
    
    if(mysqli_query($koneksi, $sql)){
        header("Location: /prototype/frontend/login/index.php");
        exit();
        
    }else {
        echo "error :" . mysqli_error($koneksi);
    }
}
?>
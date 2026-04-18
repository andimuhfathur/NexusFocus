<?php
session_start();
include '../koneksi/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "select id_user, username, email, password from user where email = '$email'";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        print_r($user['username']);

        if (password_verify($password, $user['password'])) {
            // simpan di session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['password'] = $user['password'];
            $_SESSION['username'] = $user['username'];

            echo "password Benar";

            header("Location: /prototype/frontend/index.php");
            exit();
        }else {
            echo "password salah";
            header("Location: /prototype/frontend/login/index.php");
            exit();
        }
    } else {
        echo "email tidak di temukan";
        header("Location: /prototype/frontend/login/index.php");
        exit();
    }
}

?>
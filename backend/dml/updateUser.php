<?php
session_start();
include '../koneksi/koneksi.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $jamTidur = $_POST['jamTidur'];
    $jamBangun = $_POST['jamBangun'];
    $motivasi = $_POST['motivasi'];
    $idUser = $_SESSION['user_id'];

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        $newName = time() . "_" . $fileName;

        $uploadPath = "../../uploads/" . $newName;

        $id_user = $_SESSION['user_id'];

        if (move_uploaded_file($tmpName, $uploadPath)) {

    

           $getUser = "select * from detail_user where id_user = $id_user";
           $result = mysqli_query($koneksi, $getUser);
           
           if(mysqli_num_rows($result) === 1){
               $hasil = mysqli_fetch_assoc($result);

                $sqlup = "update detail_user set imageUser = '$newName', jamTidur = '$jamTidur', jambangun = '$jamBangun', motivasiUser = '$motivasi' where id_user = '$idUser'";
                if(mysqli_query($koneksi, $sqlup)){
                    echo "sudah di update";
                    header("Location: /prototype/frontend/user/index.php");
                    exit();
                }
                echo 'update gagal';
           }

            $sql = "insert into detail_user (id_user, imageUser, jamTidur, jambangun, motivasiUser) values ('$idUser', '$newName', '$jamTidur', '$jamBangun', '$motivasi')";
            if(mysqli_query($koneksi, $sql)){
                $_SESSION['image'] = $newName;
                echo "gambar di simpan di session";
                header("Location: /prototype/frontend/user/index.php");
                exit();
            }else {
                echo "Error: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
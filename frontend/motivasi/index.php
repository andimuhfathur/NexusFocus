<?php
session_start();

include '../../backend/koneksi/koneksi.php';

$id_user = $_SESSION['user_id'];

$sql = "select jamTidur, jambangun, motivasiUser from detail_user where id_user = $id_user";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    $_SESSION['motivasiUser'] = $user['motivasiUser'];
} else {
    echo "image sudah ada";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusFocus - Motivation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white flex items-center justify-center min-h-screen">

    <div class="text-center max-w-xl px-6">

        <!-- Icon -->
        <div class="flex justify-center mb-6">
            <div class="w-12 h-12 border border-gray-500 rounded-full flex items-center justify-center">
                <span class="text-gray-400 text-xl">i</span>
            </div>
        </div>

        <!-- Title -->
        <h1 class="text-3xl md:text-4xl font-bold leading-snug mb-4">
           <?php echo $_SESSION['motivasiUser'] ?>
        </h1>

        <!-- Description -->
        <p class="text-gray-300 text-sm md:text-base mb-8">
            Gangguan sesaat akan menghancurkan aliran fokus yang sudah kamu bangun.
            Apakah kamu yakin ingin menyerah sekarang?
        </p>

        <!-- Button -->
        <a href="../focus/index.php">
            <button class="bg-cyan-300 hover:bg-cyan-300 text-black font-semibold py-3 px-8 rounded-xl w-full transition">
                Back to Focus
            </button>
        </a>

        <!-- Exit -->
        <a href="../">
            <p class="text-gray-600 text-xs mt-4 cursor-pointer hover:text-red-500 transition">
                YES, EXIT SESSION
            </p>
        </a>

    </div>

</body>

</html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /prototype/frontend/register/register.php");
    exit();
}

include '../../backend/koneksi/koneksi.php';

$id_user = $_SESSION['user_id'];

// ambil semua data penting
$sql = "SELECT imageUser, jamTidur, jambangun, waktuFocusHarian FROM detail_user WHERE id_user = $id_user";
$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die("Query error: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($result);

// kalau data kosong, kasih default
if (!$data) {
    $data = [
        'imageUser' => 'akucintakamu.png',
        'jamTidur' => null,
        'jambangun' => null,
        'waktuFocusHarian' => 0
    ];
}

// image
$_SESSION['userImage'] = $data['imageUser'] ?? 'akucintakamu.png';

// hitung durasi tidur (jam)
$jamTidur = $data['jamTidur'] ? strtotime($data['jamTidur']) : 0;
$jamBangun = $data['jambangun'] ? strtotime($data['jambangun']) : 0;

$durasiTidur = ($jamBangun - $jamTidur) / 3600 ?? 0;

// kalau tidur lewat tengah malam
if ($durasiTidur < 0) {
    $durasiTidur += 24;
}

// waktu fokus (menit → jam)
$waktuFokus = isset($data['waktuFocusHarian']) ? $data['waktuFocusHarian'] / 60 : 0;

if (!$data['jamTidur'] || !$data['jambangun']) {
    $durasiTidur = 0;
}

// hitung persen fokus
$total = $durasiTidur + $waktuFokus;
$persenFokus = $total > 0 ? round(($waktuFokus / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusFocus - Account</title>

    <!-- Tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-black text-white">

    <?php include '../dashboard/navbar.php' ?>

    <div class="flex flex-col items-center md:px-60 md:py-2 px-6 py-10 gap-10">

        <!-- PROFILE -->
        <div class="flex md:flex-row flex-col items-center gap-6">
            <img src="../../uploads/<?php echo $_SESSION['userImage'] ?>"
                class="w-40 h-40 object-cover rounded-full outline-2 outline-cyan-300/50">

            <div class="flex flex-col items-center md:items-start gap-3">
                <div class="text-3xl font-bold"><?php echo $_SESSION['username'] ?></div>
                <a href="../user/editUser.php" class="bg-white/20 px-4 py-2 rounded-xl">
                    Edit Profile
                </a>
            </div>
        </div>

        <!-- CARD -->
        <div class="w-full max-w-5xl flex md:flex-row flex-col gap-6">

            <!-- LEFT: DONUT -->
            <div class="flex-1 bg-[#111] rounded-2xl p-6 shadow-lg">

                <h2 class="text-cyan-300 text-sm tracking-widest mb-6">
                    HUMAN BATTERY
                </h2>

                <div class="flex justify-center items-center relative">
                    <canvas id="donutChart" class="w-48 h-48"></canvas>

                    <!-- tengah -->
                    <div class="absolute text-center">
                        <h1 class="text-3xl font-bold"><?php echo $persenFokus  ?? 0 ?>%</h1>
                        <p class="text-xs text-gray-400">FOCUS</p>
                    </div>
                </div>

                <!-- legend -->
                <div class="flex justify-center gap-6 mt-6 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-cyan-300 rounded-full"></span>
                        Fokus <?php echo round($waktuFokus, 1) ?? 0 ?>h
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-gray-600 rounded-full"></span>
                        Tidur <?php echo round($durasiTidur, 1) ?? 0 ?>h
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="flex md:flex-col flex-row gap-4 w-full md:w-64">

                <div class="flex-1 bg-[#111] rounded-2xl p-6 shadow-lg">
                    <p class="text-gray-400 text-xs">TOTAL FOCUS</p>
                    <h1 class="text-2xl font-bold mt-2">
                        <?php echo round($waktuFokus, 1) ?? 0 ?> Jam
                    </h1>
                </div>

                <div class="flex-1 bg-[#111] rounded-2xl p-6 shadow-lg">
                    <p class="text-cyan-300 text-xs">SLEEP DURATION</p>
                    <h1 class="text-2xl font-bold mt-2">
                        <?php echo round($durasiTidur, 1) ?? 0 ?> Jam
                    </h1>
                </div>

            </div>
        </div>

    </div>

    <!-- CHART -->
    <script>
        const ctx = document.getElementById('donutChart').getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Fokus', 'Tidur'],
                datasets: [{
                    data: [<?php echo $waktuFokus ?>, <?php echo $durasiTidur ?>],
                    backgroundColor: [
                        '#22d3ee',
                        '#374151'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>

</body>

</html>
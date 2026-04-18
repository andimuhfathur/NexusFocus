<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /prototype/frontend/register/register.php");
    exit();
}

include '../../backend/koneksi/koneksi.php';

date_default_timezone_set("Asia/Makassar");

$id_user = $_SESSION['user_id'];

$sql = "SELECT jamTidur, jambangun, waktuFocusHarian 
        FROM detail_user 
        WHERE id_user = $id_user";

$result = mysqli_query($koneksi, $sql);

// default
$jamt = "22:00:00";
$jamb = "05:00:00";
$waktuFocus = 0;

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    $jamt = $user['jamTidur'] ?? $jamt;
    $jamb = $user['jambangun'] ?? $jamb;
    $waktuFocus = isset($user['waktuFocusHarian']) ? $user['waktuFocusHarian'] / 60 : 0;
}

// =======================
// HITUNG DURASI TIDUR
// =======================
$today = date("Y-m-d");

$tidur = strtotime("$today $jamt");
$bangun = strtotime("$today $jamb");

if ($bangun <= $tidur) {
    $bangun = strtotime("+1 day", $bangun);
}

$durasiTidur = ($bangun - $tidur) / 3600; // jam

// =======================
// HUMAN BATTERY
// =======================
$idealTidur = 8;
$idealFokus = 6;

$scoreTidur = min(($durasiTidur / $idealTidur) * 100, 100);
$scoreFokus = min(($waktuFocus / $idealFokus) * 100, 100);

$humanBattery = round(($scoreTidur + $scoreFokus) / 2);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusFocus - Focus</title>
</head>

<body class="bg-black/95">
    <?php include '../../frontend/dashboard/navbar.php'; ?>

    <div class="flex flex-col gap-10 p-4">

        <!-- HUMAN BATTERY -->
        <div>
            <div class="flex justify-between items-center text-xs tracking-widest text-gray-400">
                <span>HUMAN BATTERY</span>
                <span class="text-cyan-300 font-semibold"><?php echo $humanBattery ?>%</span>
            </div>

            <!-- Progress Bar -->
            <div class="w-full h-1 bg-gray-700 rounded-full mt-2">
                <div class="h-1 bg-cyan-300 rounded-full" style="width: <?php echo $humanBattery ?>%"></div>
            </div>
        </div>

        <!-- TIMER -->
        <div class="text-center">
            <h1 class="md:text-[72px] text-[8rem] text-white font-light font-semibold" id="timer">25:00</h1>
            <p class="tracking-widest text-gray-500 text-xs mt-2">FOCUSING</p>
        </div>

        <!-- CONTROLS -->
        <div class="flex justify-center items-center gap-6">

            <button class="w-14 h-14 rounded-full bg-gray-800 text-gray-400" onclick="stopTimer()">⤴</button>

            <button class="w-16 h-16 rounded-full bg-cyan-400 text-black text-2xl" onclick="startTimer()">⚡</button>

            <button class="w-14 h-14 rounded-full bg-gray-800 text-gray-400" onclick="resetTimer()">⟳</button>

        </div>

    </div>

    <?php include '../../frontend/footer/index.php'; ?>

    <script>
        let interval = null;
        const DURASI = 25 * 60 * 1000;

        // ambil dari PHP
        let waktuFokus = <?php echo $waktuFocus; ?>;

        function startTimer() {
            if (localStorage.getItem("endTime")) return;

            const endTime = Date.now() + DURASI;
            localStorage.setItem("endTime", endTime);

            runTimer();
        }

        function runTimer() {
            interval = setInterval(() => {
                const endTime = localStorage.getItem("endTime");
                if (!endTime) return;

                const now = Date.now();
                const sisa = endTime - now;

                if (sisa <= 0) {
                    clearInterval(interval);
                    localStorage.removeItem("endTime");

                    // tambah fokus (25 menit)
                    waktuFokus += 25 / 60;

                    updateBattery();
                    return;
                }

                const menit = Math.floor(sisa / 60000);
                const detik = Math.floor((sisa % 60000) / 1000);

                document.getElementById("timer").innerText =
                    `${String(menit).padStart(2, '0')}:${String(detik).padStart(2, '0')}`;
            }, 1000);
        }

        function updateBattery() {
            let idealTidur = 8;
            let idealFokus = 6;

            let durasiTidur = <?php echo $durasiTidur; ?>;

            let scoreTidur = Math.min((durasiTidur / idealTidur) * 100, 100);
            let scoreFokus = Math.min((waktuFokus / idealFokus) * 100, 100);

            let battery = Math.round((scoreTidur + scoreFokus) / 2);

            document.querySelector(".text-cyan-300.font-semibold").innerText = battery + "%";
            document.querySelector(".bg-cyan-300").style.width = battery + "%";
        }

        function stopTimer() {
            clearInterval(interval);
            localStorage.removeItem("endTime");
            window.location.href = '../motivasi/index.php';
        }

        function resetTimer() {
            clearInterval(interval);
            localStorage.removeItem("endTime");
            document.getElementById("timer").innerText = "25:00";
        }

        window.onload = () => {
            if (localStorage.getItem("endTime")) {
                runTimer();
            }
        };
    </script>

</body>

</html>
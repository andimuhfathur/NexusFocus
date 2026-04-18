<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /prototype/frontend/register/register.php");
    exit();
}

include '../backend/koneksi/koneksi.php';

date_default_timezone_set("Asia/Makassar");

$id_user = $_SESSION['user_id'];

$sql = "SELECT jamTidur, jambangun, motivasiUser, waktuFocusHarian 
        FROM detail_user 
        WHERE id_user = $id_user";

$result = mysqli_query($koneksi, $sql);

// default
$jamt = "22:00:00";
$jamb = "05:00:00";
$motivasi = "Jangan hancurkan masa depanmu hanya karena scroll malam ini.";
$waktuFocus = 0;

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    $jamt = $user['jamTidur'] ?? $jamt;
    $jamb = $user['jambangun'] ?? $jamb;
    $motivasi = $user['motivasiUser'] ?? $motivasi;
    $waktuFocus = isset($user['waktuFocusHarian']) ? $user['waktuFocusHarian'] / 60 : 0; // jam
}

// waktu sekarang
$now = time();
$today = date("Y-m-d");

$tidur = strtotime("$today $jamt");
$bangun = strtotime("$today $jamb");

// handle lewat tengah malam
if ($bangun <= $tidur) {
    $bangun = strtotime("+1 day", $bangun);
}

// durasi tidur (jam)
$totalTidur = ($bangun - $tidur) / 3600;

// progress tidur
if ($now < $tidur) {
    $berjalan = 0;
} elseif ($now >= $tidur && $now <= $bangun) {
    $berjalan = ($now - $tidur) / 3600;
} else {
    $berjalan = $totalTidur;
}

// =======================
// HUMAN BATTERY LOGIC
// =======================

$idealTidur = 8;
$idealFokus = 6;

// skor tidur (progress real-time)
$scoreTidur = min(($berjalan / $idealTidur) * 100, 100);

// skor fokus
$scoreFokus = min(($waktuFocus / $idealFokus) * 100, 100);

// gabungan
$humanBattery = round(($scoreTidur + $scoreFokus) / 2);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexusFocus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black/95 text-white transition duration-500">

    <div class="flex flex-col p-4 gap-5">

        <div class="text-2xl md:text-4xl font-bold">
            Hai, <?php echo $_SESSION['username'] ?? 'User'; ?>
            <div class="border-b-4 border-cyan-300 w-40 mt-2 rounded"></div>
        </div>

        <!-- HUMAN BATTERY -->
        <div class="bg-[#1b1b1b] rounded-2xl p-4 flex justify-between items-center">
            <div>
                <div class="text-cyan-300 text-sm tracking-widest">Night Score</div>
                <div class="text-3xl font-bold" id="battery">
                    <?php echo $humanBattery; ?>%
                </div>
            </div>
        </div>

        <!-- MOTIVASI -->
        <div class="bg-[#1b1b1b] rounded-2xl p-4">
            <div class="text-cyan-300 text-sm">Motivation</div>
            <div class="font-bold mt-2"><?php echo $motivasi; ?></div>
        </div>

    </div>

    <script>
        const jamTidur = "<?php echo $jamt; ?>";
        const jamBangun = "<?php echo $jamb; ?>";
        const waktuFokus = <?php echo $waktuFocus; ?>;

        function parseTime(timeStr) {
            const [h, m, s] = timeStr.split(":");
            const now = new Date();
            return new Date(now.getFullYear(), now.getMonth(), now.getDate(), h, m, s);
        }

        function fixCrossDay(tidur, bangun) {
            if (bangun <= tidur) {
                bangun.setDate(bangun.getDate() + 1);
            }
            return {
                tidur,
                bangun
            };
        }

        function updateBattery() {
            const now = new Date();

            let tidur = parseTime(jamTidur);
            let bangun = parseTime(jamBangun);

            ({
                tidur,
                bangun
            } = fixCrossDay(tidur, bangun));

            let totalTidur = (bangun - tidur) / 1000 / 3600;
            let berjalan = 0;

            if (now < tidur) {
                berjalan = 0;
            } else if (now >= tidur && now <= bangun) {
                berjalan = (now - tidur) / 1000 / 3600;
            } else {
                berjalan = totalTidur;
            }

            let idealTidur = 8;
            let idealFokus = 6;

            let scoreTidur = Math.min((berjalan / idealTidur) * 100, 100);
            let scoreFokus = Math.min((waktuFokus / idealFokus) * 100, 100);

            let battery = Math.round((scoreTidur + scoreFokus) / 2);

            document.getElementById("battery").innerText = battery + "%";
        }

        setInterval(updateBattery, 1000);
        updateBattery();
    </script>

</body>

</html>
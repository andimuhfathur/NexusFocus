<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /prototype/frontend/index.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>NexusFocus - login</title>
</head>

<body class="bg-gradient-to-r from-black to-[#003737] backdrop-blur-md text-white">
    <div class="flex flex-col gap-5 justify-center items-center min-h-screen">


        <div class="flex flex-col items-center h-auto p-8 bg-white/10 backdrop-blur-xl rounded-2xl gap-4">
            <div class="text-[1.5rem] font-semibold">Edit Profile</div>

            <form method="post" action="../../backend/dml/updateUser.php" class="flex flex-col gap-3" enctype="multipart/form-data">

                <label for="image" class="text-[0.8rem] font-semibold">image</label>
                <input placeholder="image" type="file" name="image" id="image"  class="block w-full 
  file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-300 file:text-black hover:file:bg-cyan-200 transition-all delay-300">

                <label for="motivasi" class="text-[0.8rem] font-semibold">motivasi</label>
                <input placeholder="motivasi" type="text" name="motivasi" id="motivasi"  class="bg-black/30 outline-none p-2 w-[17rem] focus:border-b-2 transition-all delay-50 focus:border-cyan-300" maxlength="255" minlength="1">

                <label for="jamTidur" class="text-[0.8rem] font-semibold">jam Tidur</label>
                <input placeholder="jamTidur" type="time" name="jamTidur" id="jamTidur"  class="bg-black/30 outline-none p-2 w-[17rem] focus:border-b-2 transition-all delay-50 focus:border-cyan-300" maxlength="255" minlength="1">

                <label for="jamBangun" class="text-[0.8rem] font-semibold">jam Bangun</label>
                <input placeholder="jamBangun" type="time" name="jamBangun" id="jamBangun"  class="bg-black/30 outline-none p-2 w-[17rem] focus:border-b-2 transition-all delay-50 focus:border-cyan-300" maxlength="255" minlength="1">

                <button type="submit" class="bg-cyan-300 p-2 text-black font-bold hover:shadow-sm hover:shadow-cyan-300">Update</button>
            </form>
        </div>
    </div>
</body>

</html>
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
        <div class="flex flex-col items-center">
            <div class="text-[3rem] font-semibold text-cyan-300 ">Nexus Login</div>
            <div class="tracking-widest opacity-25">Secure Your Focus</div>
        </div>

        <div class="flex flex-col items-center h-auto p-8 bg-white/10 backdrop-blur-xl rounded-2xl gap-4">
            <div class="text-[1.5rem] font-semibold">Login account</div>
            <form method="post" action="../../backend/dml/login.php" class="flex flex-col gap-3">
                

                <label for="email" class="text-[0.8rem] font-semibold">email</label>
                <input placeholder="email" type="email" name="email" id="email" required class="bg-black/30 outline-none p-2 w-[17rem] focus:border-b-2 transition-all delay-50 focus:border-cyan-300" maxlength="255" minlength="1">

                <label for="password" class="text-[0.8rem] font-semibold">password</label>
                <input placeholder="password" type="password" name="password" id="password" required class="bg-black/30 outline-none p-2 w-[17rem] focus:border-b-2 transition-all delay-50 focus:border-cyan-300" maxlength="255" minlength="1">

                <button type="submit" class="bg-cyan-300 p-2 text-black font-bold hover:shadow-sm hover:shadow-cyan-300">Login</button>
            </form>
        </div>
    </div>
</body>

</html>
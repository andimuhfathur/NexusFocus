<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Document</title>
</head>

<body>
    <div class="md:hidden fixed flex items-center justify-around bg-[#121212] p-4  w-full max-w-md mx-auto shadow-lg top-[48rem]">

        <a href="/prototype/frontend/focus/index.php" class="flex flex-col items-center justify-center w-24 h-24  rounded-2xl text-cyan-300 transition-all scale-95">
            <svg class="w-8 h-8 mb-2" fill="currentColor" viewBox="0 0 24 24">
                <rect x="9" y="3" width="6" height="3" rx="1" />
                <circle cx="12" cy="14" r="8" />
            </svg>
            <span class="text-[10px] font-bold tracking-widest">FOCUS</span>
        </a>

        <a href="/prototype/frontend/" class="flex flex-col items-center justify-center w-24 h-24 text-cyan-300 hover:text-gray-300 transition-all active:scale-95">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            <span class="text-[10px] font-semibold tracking-widest">NIGHT</span>
        </a>

        <a href="/prototype/frontend/notifikasi/index.php" class="flex flex-col items-center justify-center w-24 h-24 text-cyan-300 hover:text-gray-300 transition-all active:scale-95">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v16M16 4v16M12 4v16" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 8h4M14 10h4M10 16h4" />
            </svg>
            <span class="text-[10px] font-semibold tracking-widest">NOTIFICATION</span>
        </a>

    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Notification Feed</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black/95 text-gray-200 font-sans">

<?php include '../../frontend/dashboard/navbar.php' ?>

    <div class="p-4">

        <!-- Header -->
        <h1 class="text-2xl font-bold text-white mb-2">
            Filter Notification
        </h1>
        <p class="text-sm text-gray-400 mb-6">
            WhatsApp focus system with filtered real-time notifications.
        </p>

        <!-- QR Section -->
        <div class="max-w-md mx-auto bg-white border border-gray-700 rounded-xl p-4 mb-4 text-center">
            <h2 class="text-lg font-semibold text-white mb-3">Scan QR WhatsApp</h2>
            <div id="qrcode" class="flex justify-center p-4">

            </div>
            <p id="status" class="text-sm text-gray-400 mt-3"></p>
        </div>

        <!-- Toggle Focus -->
        <button onclick="toggleFocus()"
            class="flex justify-center max-w-md mx-auto  w-full bg-cyan-400 hover:bg-cyan-500 text-black font-semibold py-2 rounded-xl mb-6 transition">
            Mode Fokus: OFF
        </button>

        <!-- Live Feed Header -->
        <div class="flex justify-between items-center mb-3">
            <span class="text-cyan-400 text-sm font-semibold tracking-wider">
                LIVE CHAT
            </span>
            <span class="text-xs text-gray-400 flex items-center gap-1">
                <span class="w-2 h-2 bg-cyan-400 rounded-full"></span>
                STREAM ACTIVE
            </span>
        </div>

        <!-- Chat Container -->
        <div id="chatbox" class="space-y-3"></div>

    </div>

    <?php include '../footer/index.php' ?>

<script src="https://cdn.socket.io/4.0.0/socket.io.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        const socket = io('http://localhost:3000');
        let focus = false;

        let lastQR ='';

        // QR
        socket.on('qr', (qr) => {
            console.log("qr muncul");

            if(qr === lastQR) return;
            lastQR = qr;
            
            document.getElementById('qrcode').innerHTML = "";
            new QRCode(document.getElementById("qrcode"), {
                text: qr,
                width: 300,
                height: 300
            });
        });

        socket.on('connect', () => {
            console.log("terhubung ke node");
        })

        socket.on('connect_error', (err) => {
            console.log('error :' + err.message);
            
        })

        // Status
        socket.on('status', (msg) => {
            document.getElementById('status').innerText = msg;
        });

        // Chat masuk
        socket.on('chat', (data) => {
            const chatbox = document.getElementById('chatbox');

            const div = document.createElement('div');

            let border = 'border-gray-700';
            let label = 'SYSTEM';
            let color = 'text-gray-400';

            if (data.kategori === 'akademik') {
                border = 'border-green-400';
                label = 'ACADEMIC';
                color = 'text-green-400';
            }

            if (data.kategori === 'keluarga') {
                border = 'border-blue-400';
                label = 'FAMILY';
                color = 'text-blue-400';
            }

            div.className = `bg-gradient-to-r from-gray-800 to-gray-900 border ${border} rounded-xl p-4 shadow-md`;

            div.innerHTML = `
        <div class="flex justify-between mb-1">
            <span class="text-xs ${color} font-semibold">${label}</span>
            <span class="text-xs text-gray-400">now</span>
        </div>
        <h2 class="text-sm font-semibold text-white mb-1">
            ${data.pengirim}
        </h2>
        <p class="text-sm text-gray-400">
            ${data.pesan}
        </p>
    `;

            chatbox.prepend(div);
        });

        // Toggle focus
        function toggleFocus() {
            focus = !focus;
            socket.emit('toggleFocus', focus);

            const btn = document.querySelector('button');
            btn.innerText = "Mode Fokus: " + (focus ? "ON" : "OFF");

            if (focus) {
                btn.classList.remove('bg-cyan-400');
                btn.classList.add('bg-red-400');
            } else {
                btn.classList.remove('bg-red-400');
                btn.classList.add('bg-cyan-400');
            }
        }
    </script>



</body>

</html>
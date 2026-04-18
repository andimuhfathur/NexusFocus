const { Client, LocalAuth } = require('whatsapp-web.js');
const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const axios = require('axios');

const app = express();
const server = http.createServer(app);
const io = socketIo(server, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    }
});

const client = new Client({
    
    puppeteer: {
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    }
});

let focusMode = false;

// halaman web
app.get('/', (req, res) => {
    res.sendFile(__dirname + '/notifikasi/index.php');
});

// kirim QR ke web
client.on('qr', (qr) => {
    console.log("Qr Berhasil");
    io.emit('qr', qr);
});

// status ready
client.on('ready', () => {
    console.log('WhatsApp siap!');
    io.emit('status', 'WhatsApp terhubung');
});

// fungsi kategori
function kategori(text) {
    text = text.toLowerCase();

    if (text.includes('tugas') || text.includes('dosen')) {
        return 'akademik';
    } else if (text.includes('ibu') || text.includes('keluarga')) {
        return 'keluarga';
    } else {
        return 'lainnya';
    }
}

// terima chat
client.on('message', async (message) => {
    const kat = kategori(message.body);

    // filter mode fokus
    if (focusMode && kat !== 'akademik') {
        return;
    }

    // kirim ke web
    io.emit('chat', {
        pengirim: message.from,
        pesan: message.body,
        kategori: kat
    });

    // kirim ke PHP API
    try {
        await axios.post('http://localhost/prototype/backend/api/index.php', {
            pengirim: message.from,
            pesan: message.body
        });
    } catch (err) {
        console.error('Gagal kirim ke PHP:', err.message);
    }
});

// socket
io.on('connection', (socket) => {
    console.log('User connect');

    socket.on('toggleFocus', (status) => {
        focusMode = status;
        console.log('Mode Fokus:', focusMode);
    });
});

client.initialize();

server.listen(3000, () => {
    console.log('Server: http://localhost:3000');
});
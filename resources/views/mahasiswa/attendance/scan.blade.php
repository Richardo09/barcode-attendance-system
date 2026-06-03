<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Absen - Barcode Attendance System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .navbar {
            background: #111827;
            color: white;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-title {
            font-size: 18px;
            font-weight: bold;
        }

        .navbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .back-link {
            display: inline-block;
            padding: 8px 14px;
            background: #374151;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .logout-button {
            padding: 8px 14px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            padding: 28px;
        }

        .card {
            max-width: 680px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 22px;
            text-align: center;
        }

        .scanner-box {
            position: relative;
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            background: #111827;
            border-radius: 14px;
            overflow: hidden;
        }

        video {
            width: 100%;
            display: block;
            background: #111827;
        }

        canvas {
            display: none;
        }

        .scanner-frame {
            position: absolute;
            inset: 18%;
            border: 3px solid #22c55e;
            border-radius: 14px;
            box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.35);
        }

        .status-box {
            margin-top: 18px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
            text-align: center;
        }

        .status-info {
            background: #eff6ff;
            color: #1e40af;
        }

        .status-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-success {
            background: #dcfce7;
            color: #166534;
        }

        .button-row {
            display: flex;
            gap: 10px;
            margin-top: 18px;
            justify-content: center;
        }

        .camera-button {
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .stop-button {
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .note {
            margin-top: 18px;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .navbar-actions {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
            }

            .back-link,
            .logout-button {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }

            .container {
                padding: 18px;
            }

            .card {
                padding: 18px;
            }

            .button-row {
                flex-direction: column;
            }

            .camera-button,
            .stop-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Scan Absen</div>

        <div class="navbar-actions">
            <a href="{{ route('dashboard') }}" class="back-link">Kembali</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>Scan Absen</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong><br>
                Arahkan kamera ke QR Code yang ditampilkan dosen.
            </div>

            <div class="scanner-box">
                <video id="camera" autoplay muted playsinline></video>
                <canvas id="canvas"></canvas>
                <div class="scanner-frame"></div>
            </div>

            <div id="statusBox" class="status-box status-info">
                Tekan tombol mulai kamera, lalu arahkan kamera ke QR Code dosen.
            </div>

            <div class="button-row">
                <button type="button" class="camera-button" onclick="startScanner()">
                    Mulai Kamera
                </button>

                <button type="button" class="stop-button" onclick="stopScanner()">
                    Matikan Kamera
                </button>
            </div>

            <div class="note">
                Tidak ada fitur upload foto. Absensi hanya bisa dilakukan dengan scan QR Code langsung dari kamera.
                QR Code hanya aktif selama 1 menit.
            </div>
        </div>
    </div>

    <script src="/js/jsQR.js"></script>

    <script>
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const canvasContext = canvas.getContext('2d');
        const statusBox = document.getElementById('statusBox');

        let stream = null;
        let scannerInterval = null;
        let isProcessing = false;

        function setStatus(message, type = 'info') {
            statusBox.className = 'status-box';

            if (type === 'success') {
                statusBox.classList.add('status-success');
            } else if (type === 'error') {
                statusBox.classList.add('status-error');
            } else {
                statusBox.classList.add('status-info');
            }

            statusBox.innerText = message;
        }

        async function startScanner() {
            if (typeof jsQR === 'undefined') {
                setStatus(
                    'Library scanner belum terbaca. Buka https://overcrowd-dilute-anything.ngrok-free.dev/js/jsQR.js di browser. Jika tidak muncul kode JavaScript, file public/js/jsQR.js belum terbaca.',
                    'error'
                );
                return;
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                setStatus(
                    'Browser tidak mendukung akses kamera. Gunakan Chrome Android dan buka lewat HTTPS ngrok.',
                    'error'
                );
                return;
            }

            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: {
                            ideal: 'environment'
                        }
                    },
                    audio: false
                });

                video.srcObject = stream;

                setStatus('Kamera aktif. Arahkan kamera ke QR Code dosen.', 'info');

                scannerInterval = setInterval(scanFrame, 500);
            } catch (error) {
                console.error(error);

                setStatus(
                    'Gagal membuka kamera. Pastikan izin kamera diberikan dan website dibuka dari HTTPS ngrok.',
                    'error'
                );
            }
        }

        function scanFrame() {
            if (isProcessing || video.readyState !== video.HAVE_ENOUGH_DATA) {
                return;
            }

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            canvasContext.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvasContext.getImageData(0, 0, canvas.width, canvas.height);
            const qrResult = jsQR(imageData.data, imageData.width, imageData.height);

            if (qrResult && qrResult.data) {
                isProcessing = true;

                setStatus('QR Code terbaca. Memproses absensi...', 'success');

                stopScanner();

                handleQrResult(qrResult.data);
            }
        }

        function stopScanner() {
            if (scannerInterval) {
                clearInterval(scannerInterval);
                scannerInterval = null;
            }

            if (stream) {
                stream.getTracks().forEach(function (track) {
                    track.stop();
                });

                stream = null;
            }

            video.srcObject = null;
        }

        function handleQrResult(qrValue) {
            if (!qrValue) {
                setStatus('QR Code tidak valid.', 'error');
                isProcessing = false;
                return;
            }

            if (qrValue.includes('/attendance/scan/')) {
                window.location.href = qrValue;
                return;
            }

            if (qrValue.startsWith('ABS-')) {
                window.location.href = '/attendance/scan/' + encodeURIComponent(qrValue);
                return;
            }

            setStatus('QR Code tidak dikenali oleh sistem.', 'error');
            isProcessing = false;
        }

        window.addEventListener('beforeunload', function () {
            stopScanner();
        });
    </script>
</body>
</html>
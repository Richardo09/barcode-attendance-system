<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Barcode Attendance System</title>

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
            max-width: 760px;
            margin: 0 auto 22px;
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        h1,
        h2 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .info-box {
            background: #f9fafb;
            padding: 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .profile-photo-box {
            display: flex;
            gap: 18px;
            align-items: center;
            margin-bottom: 22px;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 999px;
            object-fit: cover;
            border: 3px solid #e5e7eb;
            background: #f3f4f6;
        }

        .profile-placeholder {
            width: 110px;
            height: 110px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1e40af;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 34px;
            font-weight: bold;
            border: 3px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .submit-button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
        }

        .submit-button:hover {
            background: #1d4ed8;
        }

        .camera-box {
            background: #111827;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        video,
        canvas,
        .preview-image {
            width: 100%;
            display: block;
        }

        canvas {
            display: none;
        }

        .preview-image {
            display: none;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 12px;
        }

        .camera-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .camera-button {
            flex: 1;
            padding: 11px 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .capture-button {
            flex: 1;
            padding: 11px 12px;
            background: #059669;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .stop-button {
            flex: 1;
            padding: 11px 12px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .camera-status {
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 16px;
            background: #f9fafb;
            color: #374151;
        }

        .note {
            margin-top: 14px;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.5;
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

            .profile-photo-box {
                flex-direction: column;
                align-items: flex-start;
            }

            .camera-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Profil</div>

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
            <h1>Profil User</h1>

            <div class="subtitle">
                Kelola foto profil dan password akun Anda.
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="profile-photo-box">
                @if ($user->profile_photo)
                    <img 
                        src="{{ asset('storage/' . $user->profile_photo) }}" 
                        alt="Foto Profil"
                        class="profile-photo"
                    >
                @else
                    <div class="profile-placeholder">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <strong>{{ $user->name }}</strong><br>
                    <span>{{ $user->email }}</span><br>
                    <span>{{ strtoupper($user->role) }}</span>
                </div>
            </div>

            <div class="info-box">
                <strong>Nama:</strong> {{ $user->name }}<br>
                <strong>Email:</strong> {{ $user->email }}<br>
                <strong>Role:</strong> {{ strtoupper($user->role) }}
            </div>
        </div>

        <div class="card">
            <h2>Ubah Foto Profil</h2>

            <div class="subtitle">
                Gunakan kamera langsung untuk mengambil foto profil.
            </div>

            <form action="{{ route('profile.photo.update') }}" method="POST" onsubmit="return validatePhotoBeforeSubmit()">
                @csrf
                @method('PUT')

                <div class="camera-box">
                    <video id="camera" autoplay muted playsinline></video>
                    <canvas id="canvas"></canvas>
                </div>

                <img id="previewImage" class="preview-image" alt="Preview foto profil">

                <input type="hidden" id="photo_data" name="photo_data">

                <div class="camera-status" id="cameraStatus">
                    Tekan <strong>Mulai Kamera</strong>, lalu tekan <strong>Ambil Foto</strong>.
                </div>

                <div class="camera-actions">
                    <button type="button" class="camera-button" onclick="startCamera()">
                        Mulai Kamera
                    </button>

                    <button type="button" class="capture-button" onclick="capturePhoto()">
                        Ambil Foto
                    </button>

                    <button type="button" class="stop-button" onclick="stopCamera()">
                        Matikan Kamera
                    </button>
                </div>

                <button type="submit" class="submit-button">
                    Simpan Foto Profil
                </button>
            </form>
        </div>

        <div class="card">
            <h2>Ubah Password</h2>

            <div class="subtitle">
                Gunakan password minimal 6 karakter.
            </div>

            <form 
                action="{{ route('profile.password.update') }}" 
                method="POST"
                onsubmit="return confirm('Simpan password baru?')"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Password Lama</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="new_password">Password Baru</label>
                    <input 
                        type="password" 
                        id="new_password" 
                        name="new_password" 
                        minlength="6"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                    <input 
                        type="password" 
                        id="new_password_confirmation" 
                        name="new_password_confirmation" 
                        minlength="6"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Simpan Password Baru
                </button>
            </form>

            <div class="note">
                Setelah password diubah, gunakan password baru saat login berikutnya.
            </div>
        </div>
    </div>

    <script>
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const previewImage = document.getElementById('previewImage');
        const photoDataInput = document.getElementById('photo_data');
        const cameraStatus = document.getElementById('cameraStatus');

        let stream = null;

        function setCameraStatus(message) {
            cameraStatus.innerHTML = message;
        }

        async function startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                setCameraStatus('Browser tidak mendukung akses kamera. Gunakan Chrome dan buka lewat HTTPS jika memakai HP.');
                return;
            }

            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: {
                            ideal: 'user'
                        }
                    },
                    audio: false
                });

                video.srcObject = stream;
                setCameraStatus('Kamera aktif. Arahkan kamera ke wajah, lalu tekan <strong>Ambil Foto</strong>.');
            } catch (error) {
                console.error(error);
                setCameraStatus('Gagal membuka kamera. Pastikan izin kamera diberikan.');
            }
        }

        function capturePhoto() {
            if (!stream || video.readyState !== video.HAVE_ENOUGH_DATA) {
                setCameraStatus('Kamera belum siap. Tekan Mulai Kamera dan tunggu sampai gambar kamera muncul.');
                return;
            }

            const maxWidth = 500;
            const ratio = video.videoHeight / video.videoWidth;

            canvas.width = maxWidth;
            canvas.height = Math.round(maxWidth * ratio);

            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvas.toDataURL('image/jpeg', 0.8);

            photoDataInput.value = imageData;
            previewImage.src = imageData;
            previewImage.style.display = 'block';

            setCameraStatus('Foto berhasil diambil. Jika sudah sesuai, tekan <strong>Simpan Foto Profil</strong>.');
            stopCamera();
        }

        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(function (track) {
                    track.stop();
                });

                stream = null;
            }

            video.srcObject = null;
        }

        function validatePhotoBeforeSubmit() {
            if (!photoDataInput.value) {
                alert('Silakan ambil foto profil terlebih dahulu.');
                return false;
            }

            return true;
        }

        window.addEventListener('beforeunload', function () {
            stopCamera();
        });
    </script>
</body>
</html>
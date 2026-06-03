<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Surat Izin/Sakit - Barcode Attendance System</title>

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

        .grid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 20px;
            align-items: start;
        }

        .card {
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

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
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

        .camera-status {
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 16px;
            background: #f9fafb;
            color: #374151;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            text-align: left;
            font-size: 13px;
            color: #374151;
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .file-link {
            display: inline-block;
            padding: 7px 10px;
            background: #2563eb;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 26px;
            background: #f9fafb;
            border-radius: 10px;
        }

        @media (max-width: 1100px) {
            .grid {
                grid-template-columns: 1fr;
            }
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

            .camera-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Upload Surat Izin/Sakit</div>

        <div class="navbar-actions">
            <a href="{{ route('dashboard') }}" class="back-link">Kembali</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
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

        <div class="grid">
            <div class="card">
                <h1>Upload Surat</h1>

                <div class="subtitle">
                    Mahasiswa: <strong>{{ $student->student_name }}</strong><br>
                    NIM: <strong>{{ $student->nim }}</strong><br>
                    Kelas: <strong>{{ $student->class_name }}</strong>
                </div>

                <div class="info">
                    Bukti izin/sakit sekarang memakai kamera langsung di halaman.
                    Tidak memakai file picker, jadi tidak terkena error <strong>ERR_UPLOAD_FILE_CHANGED</strong>.
                </div>

                <div class="warning">
                    Setelah kamera aktif, arahkan kamera ke surat/bukti, lalu tekan <strong>Ambil Foto</strong>.
                    Pastikan preview foto muncul sebelum mengirim pengajuan.
                </div>

                <form action="{{ route('mahasiswa.permissions.store') }}" method="POST" onsubmit="return validatePhotoBeforeSubmit()">
                    @csrf

                    <div class="form-group">
                        <label for="schedule_id">Mata Kuliah / Jadwal</label>
                        <select id="schedule_id" name="schedule_id" required>
                            <option value="">-- Pilih Jadwal --</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->subject_name }} - {{ ucfirst($schedule->day) }}
                                    {{ substr($schedule->start_time, 0, 5) }}-{{ substr($schedule->end_time, 0, 5) }}
                                    - {{ $schedule->lecturer_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="type">Jenis Pengajuan</label>
                        <select id="type" name="type" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="izin" {{ old('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ old('type') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="request_date">Tanggal Izin/Sakit</label>
                        <input 
                            type="date" 
                            id="request_date" 
                            name="request_date" 
                            value="{{ old('request_date') }}" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="reason">Alasan</label>
                        <textarea 
                            id="reason" 
                            name="reason" 
                            placeholder="Contoh: Sakit demam dan tidak bisa mengikuti perkuliahan."
                            required
                        >{{ old('reason') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Surat/Bukti</label>

                        <div class="camera-box">
                            <video id="camera" autoplay muted playsinline></video>
                            <canvas id="canvas"></canvas>
                        </div>

                        <img id="previewImage" class="preview-image" alt="Preview foto surat">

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
                    </div>

                    <button type="submit" class="submit-button">
                        Kirim Pengajuan
                    </button>
                </form>
            </div>

            <div class="card">
                <h2>Riwayat Pengajuan</h2>

                <div class="subtitle">
                    Daftar surat izin/sakit yang pernah Anda upload.
                </div>

                @if (count($permissionRequests) > 0)
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Kuliah</th>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>File</th>
                                    <th>Catatan Dosen</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissionRequests as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $item->subject_name }}</strong>
                                            <div class="small-text">Kode: {{ $item->subject_code }}</div>
                                            <div class="small-text">Dosen: {{ $item->lecturer_name }}</div>
                                        </td>
                                        <td>{{ $item->request_date }}</td>
                                        <td>{{ ucfirst($item->type) }}</td>
                                        <td>
                                            @if ($item->status === 'pending')
                                                <span class="badge badge-pending">Pending</span>
                                            @elseif ($item->status === 'approved')
                                                <span class="badge badge-approved">Diterima</span>
                                            @else
                                                <span class="badge badge-rejected">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a 
                                                href="{{ asset('storage/' . $item->file_path) }}" 
                                                target="_blank" 
                                                class="file-link"
                                            >
                                                Lihat File
                                            </a>
                                        </td>
                                        <td>
                                            {{ $item->review_note ?? '-' }}
                                            @if ($item->reviewer_name)
                                                <div class="small-text">
                                                    Oleh: {{ $item->reviewer_name }}
                                                </div>
                                            @endif
                                            @if ($item->reviewed_at)
                                                <div class="small-text">
                                                    Pada: {{ $item->reviewed_at }}
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">
                        Belum ada pengajuan surat izin/sakit.
                    </div>
                @endif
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
                setCameraStatus('Browser tidak mendukung akses kamera. Gunakan Chrome dan buka lewat HTTPS ngrok.');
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
                setCameraStatus('Kamera aktif. Arahkan kamera ke surat/bukti, lalu tekan <strong>Ambil Foto</strong>.');
            } catch (error) {
                console.error(error);
                setCameraStatus('Gagal membuka kamera. Pastikan izin kamera diberikan dan website dibuka lewat HTTPS ngrok.');
            }
        }

        function capturePhoto() {
            if (!stream || video.readyState !== video.HAVE_ENOUGH_DATA) {
                setCameraStatus('Kamera belum siap. Tekan Mulai Kamera dan tunggu sampai gambar kamera muncul.');
                return;
            }

            const maxWidth = 900;
            const ratio = video.videoHeight / video.videoWidth;

            canvas.width = maxWidth;
            canvas.height = Math.round(maxWidth * ratio);

            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvas.toDataURL('image/jpeg', 0.8);

            photoDataInput.value = imageData;
            previewImage.src = imageData;
            previewImage.style.display = 'block';

            setCameraStatus('Foto berhasil diambil. Jika sudah jelas, tekan <strong>Kirim Pengajuan</strong>.');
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
                alert('Silakan ambil foto surat/bukti terlebih dahulu.');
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
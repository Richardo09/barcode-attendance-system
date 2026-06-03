<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Jadwal - Barcode Attendance System</title>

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
            max-width: 720px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .info-box {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .schedule-info {
            background: #f9fafb;
            padding: 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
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

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            background: white;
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
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Ubah Jadwal</div>

        <div class="navbar-actions">
            <a href="{{ route('dosen.reschedules.index') }}" class="back-link">Kembali</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>Ubah Jadwal Mengajar</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong><br>
                NIDN: <strong>{{ $lecturer->nidn }}</strong>
            </div>

            <div class="info-box">
                Dosen hanya dapat mengubah hari, jam, dan ruangan.
                Kelas dan mata kuliah tetap mengikuti jadwal yang sudah dibuat admin.
            </div>

            @if ($errors->any())
                <div class="error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="schedule-info">
                <strong>Mata Kuliah:</strong> {{ $schedule->subject_name }}<br>
                <strong>Kode:</strong> {{ $schedule->subject_code }}<br>
                <strong>Kelas:</strong> {{ $schedule->class_name }}<br>
                <strong>Dosen:</strong> {{ $schedule->lecturer_name }}
            </div>

            <form 
                action="{{ route('dosen.reschedules.update', $schedule->id) }}" 
                method="POST"
                onsubmit="return confirm('Simpan perubahan jadwal ini?')"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="day">Hari</label>
                    <select id="day" name="day" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="senin" {{ old('day', $schedule->day) === 'senin' ? 'selected' : '' }}>Senin</option>
                        <option value="selasa" {{ old('day', $schedule->day) === 'selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="rabu" {{ old('day', $schedule->day) === 'rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="kamis" {{ old('day', $schedule->day) === 'kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="jumat" {{ old('day', $schedule->day) === 'jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="sabtu" {{ old('day', $schedule->day) === 'sabtu' ? 'selected' : '' }}>Sabtu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="start_time">Jam Mulai</label>
                    <input 
                        type="time" 
                        id="start_time" 
                        name="start_time" 
                        value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="end_time">Jam Selesai</label>
                    <input 
                        type="time" 
                        id="end_time" 
                        name="end_time" 
                        value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="room">Ruangan</label>
                    <input 
                        type="text" 
                        id="room" 
                        name="room" 
                        value="{{ old('room', $schedule->room) }}"
                        placeholder="Contoh: R-101"
                    >
                </div>

                <button type="submit" class="submit-button">
                    Simpan Perubahan Jadwal
                </button>
            </form>
        </div>
    </div>
</body>
</html>
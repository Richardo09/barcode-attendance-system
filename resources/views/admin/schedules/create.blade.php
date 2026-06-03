<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal - Barcode Attendance System</title>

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

        .back-link {
            display: inline-block;
            padding: 8px 14px;
            background: #374151;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .container {
            padding: 28px;
        }

        .card {
            max-width: 760px;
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
            margin-bottom: 22px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .full {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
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

        .button-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .submit-button {
            padding: 11px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-link {
            padding: 11px 16px;
            background: #6b7280;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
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

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .container {
                padding: 18px;
            }

            .card {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: span 1;
            }

            .button-row {
                flex-direction: column;
            }

            .submit-button,
            .cancel-link {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Tambah Jadwal</div>
        <a href="{{ route('admin.schedules.index') }}" class="back-link">Kembali</a>
    </div>

    <div class="container">
        <div class="card">
            <h1>Tambah Jadwal Perkuliahan</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="info">
                Sistem akan menolak jadwal jika bentrok dengan jadwal kelas atau jadwal dosen pada hari dan jam yang sama.
            </div>

            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="class_id">Kelas</label>
                        <select id="class_id" name="class_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="day">Hari</label>
                        <select id="day" name="day" required>
                            <option value="">-- Pilih Hari --</option>
                            <option value="senin" {{ old('day') === 'senin' ? 'selected' : '' }}>Senin</option>
                            <option value="selasa" {{ old('day') === 'selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="rabu" {{ old('day') === 'rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="kamis" {{ old('day') === 'kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="jumat" {{ old('day') === 'jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="sabtu" {{ old('day') === 'sabtu' ? 'selected' : '' }}>Sabtu</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label for="lecturer_subject_id">Dosen dan Mata Kuliah</label>
                        <select id="lecturer_subject_id" name="lecturer_subject_id" required>
                            <option value="">-- Pilih Dosen dan Mata Kuliah --</option>
                            @foreach ($lecturerSubjects as $item)
                                <option value="{{ $item->id }}" {{ old('lecturer_subject_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->lecturer_name }} - {{ $item->subject_name }} ({{ $item->subject_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="start_time">Jam Mulai</label>
                        <input 
                            type="time" 
                            id="start_time" 
                            name="start_time" 
                            value="{{ old('start_time') }}" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="end_time">Jam Selesai</label>
                        <input 
                            type="time" 
                            id="end_time" 
                            name="end_time" 
                            value="{{ old('end_time') }}" 
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <label for="room">Ruangan</label>
                        <input 
                            type="text" 
                            id="room" 
                            name="room" 
                            value="{{ old('room') }}" 
                            placeholder="Contoh: Ruang A106"
                        >
                    </div>
                </div>

                <div class="button-row">
                    <button type="submit" class="submit-button">
                        Simpan Jadwal
                    </button>

                    <a href="{{ route('admin.schedules.index') }}" class="cancel-link">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
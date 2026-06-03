<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungkan Mata Kuliah - Barcode Attendance System</title>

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

        .logout-button,
        .delete-button,
        .submit-button {
            padding: 9px 14px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-button,
        .delete-button {
            background: #dc2626;
        }

        .submit-button {
            background: #2563eb;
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
            grid-template-columns: 360px 1fr;
            gap: 20px;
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
            margin-bottom: 20px;
            line-height: 1.5;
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

        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            background: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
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
            background: #dbeafe;
            color: #1e40af;
        }

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 24px;
        }

        .disabled-text {
            color: #6b7280;
            font-size: 13px;
        }

        @media (max-width: 900px) {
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
            }

            .container {
                padding: 18px;
            }

            .card {
                padding: 18px;
            }

            .submit-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Hubungkan Mata Kuliah dengan Dosen</div>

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

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid">
            <div class="card">
                <h1>Tambah Relasi</h1>
                <div class="subtitle">
                    Pilih dosen dan mata kuliah yang akan dihubungkan.
                </div>

                <form action="{{ route('admin.lecturer-subjects.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="lecturer_id">Dosen</label>
                        <select id="lecturer_id" name="lecturer_id" required>
                            <option value="">-- Pilih Dosen --</option>
                            @foreach ($lecturers as $lecturer)
                                <option value="{{ $lecturer->id }}" {{ old('lecturer_id') == $lecturer->id ? 'selected' : '' }}>
                                    {{ $lecturer->name }} - {{ $lecturer->nidn }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subject_id">Mata Kuliah</label>
                        <select id="subject_id" name="subject_id" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} - {{ $subject->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="submit-button">
                        Simpan Relasi
                    </button>
                </form>
            </div>

            <div class="card">
                <h2>Daftar Relasi Dosen dan Mata Kuliah</h2>
                <div class="subtitle">
                    Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Dosen</th>
                                <th>Mata Kuliah</th>
                                <th>Dipakai Jadwal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lecturerSubjects as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->lecturer_name }}</strong>
                                        <div class="small-text">NIDN: {{ $item->nidn }}</div>
                                    </td>
                                    <td>
                                        <strong>{{ $item->subject_name }}</strong>
                                        <div class="small-text">Kode: {{ $item->subject_code }}</div>
                                    </td>
                                    <td>
                                        <span class="badge">{{ $item->schedule_count }} Jadwal</span>
                                    </td>
                                    <td>
                                        @if ((int) $item->schedule_count === 0)
                                            <form 
                                                action="{{ route('admin.lecturer-subjects.destroy', $item->id) }}" 
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus relasi ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <div class="disabled-text">
                                                Tidak bisa dihapus karena sudah dipakai jadwal.
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada relasi dosen dan mata kuliah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
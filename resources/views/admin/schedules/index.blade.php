<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal - Barcode Attendance System</title>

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

        .back-link,
        .add-link,
        .edit-link {
            display: inline-block;
            padding: 8px 14px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .back-link {
            background: #374151;
        }

        .add-link {
            background: #2563eb;
        }

        .edit-link {
            background: #059669;
            margin-bottom: 6px;
        }

        .logout-button,
        .delete-button {
            padding: 8px 14px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-button,
        .delete-button {
            background: #dc2626;
        }

        .delete-button {
            font-size: 13px;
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

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 22px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1060px;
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
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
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
            line-height: 1.4;
        }

        .action-column {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .navbar-actions,
            .card-header {
                flex-direction: column;
                align-items: flex-start;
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
        <div class="navbar-title">Kelola Jadwal</div>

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

        <div class="card">
            <div class="card-header">
                <div>
                    <h1>Jadwal Perkuliahan</h1>
                    <div class="subtitle">
                        Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
                    </div>
                </div>

                <a href="{{ route('admin.schedules.create') }}" class="add-link">
                    + Tambah Jadwal
                </a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th>Absensi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $index => $schedule)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $schedule->class_name }}</strong></td>
                                <td>
                                    <strong>{{ $schedule->subject_name }}</strong>
                                    <div class="small-text">Kode: {{ $schedule->subject_code }}</div>
                                </td>
                                <td>
                                    <strong>{{ $schedule->lecturer_name }}</strong>
                                    <div class="small-text">NIDN: {{ $schedule->nidn }}</div>
                                </td>
                                <td>{{ ucfirst($schedule->day) }}</td>
                                <td>
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>
                                <td>{{ $schedule->room ?? '-' }}</td>
                                <td>
                                    @if ($schedule->is_active)
                                        <span class="badge badge-active">Aktif</span>
                                    @else
                                        <span class="badge badge-inactive">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-active">
                                        {{ $schedule->attendance_session_count }} Sesi
                                    </span>
                                </td>
                                <td>
                                    <div class="action-column">
                                        <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="edit-link">
                                            Edit
                                        </a>

                                        @if ((int) $schedule->attendance_session_count === 0)
                                            <form 
                                                action="{{ route('admin.schedules.destroy', $schedule->id) }}" 
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <div class="disabled-text">
                                                Tidak bisa dihapus karena sudah digunakan absensi.
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="empty">
                                    Belum ada jadwal perkuliahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
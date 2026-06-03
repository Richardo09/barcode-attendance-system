<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar - Barcode Attendance System</title>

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

        .card {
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
            line-height: 1.5;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .schedule-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px;
            background: #ffffff;
        }

        .schedule-card h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .schedule-info {
            color: #374151;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 14px;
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

        .barcode-button {
            width: 100%;
            padding: 11px 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            text-align: center;
            box-sizing: border-box;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 14px;
        }

        .barcode-button:hover {
            background: #1d4ed8;
        }

        .active-link {
            display: inline-block;
            width: 100%;
            padding: 11px 12px;
            background: #059669;
            color: white;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
            font-size: 14px;
            font-weight: bold;
            margin-top: 14px;
        }

        .button-disabled {
            display: inline-block;
            width: 100%;
            padding: 11px 12px;
            background: #9ca3af;
            color: white;
            border-radius: 8px;
            text-align: center;
            box-sizing: border-box;
            font-size: 14px;
            margin-top: 14px;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 30px;
            background: #f9fafb;
            border-radius: 12px;
        }

        @media (max-width: 1000px) {
            .schedule-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .schedule-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Jadwal Mengajar</div>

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
            <h1>Jadwal Mengajar Dosen</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong><br>
                NIDN: <strong>{{ $lecturer->nidn }}</strong>
            </div>

            @if (count($schedules) > 0)
                <div class="schedule-grid">
                    @foreach ($schedules as $schedule)
                        <div class="schedule-card">
                            <h2>{{ $schedule->subject_name }}</h2>

                            <div class="schedule-info">
                                <strong>Kode:</strong> {{ $schedule->subject_code }}<br>
                                <strong>Kelas:</strong> {{ $schedule->class_name }}<br>
                                <strong>Hari:</strong> {{ ucfirst($schedule->day) }}<br>
                                <strong>Jam:</strong>
                                {{ substr($schedule->start_time, 0, 5) }}
                                -
                                {{ substr($schedule->end_time, 0, 5) }}<br>
                                <strong>Ruangan:</strong> {{ $schedule->room ?? '-' }}<br>
                                <strong>Total Sesi Absensi:</strong> {{ $schedule->attendance_session_count }}
                            </div>

                            @if ($schedule->is_active)
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge badge-inactive">Tidak Aktif</span>
                            @endif

                            @if ($schedule->is_active)
                                @if ($schedule->active_attendance_session_id)
                                    <a 
                                        href="{{ route('dosen.attendance-sessions.show', $schedule->active_attendance_session_id) }}" 
                                        class="active-link"
                                    >
                                        Lihat Barcode Aktif
                                    </a>
                                @else
                                    <form 
                                        action="{{ route('dosen.attendance-sessions.store', $schedule->id) }}" 
                                        method="POST"
                                        onsubmit="return confirm('Buat barcode absensi untuk jadwal ini?')"
                                    >
                                        @csrf
                                        <button type="submit" class="barcode-button">
                                            Buat Barcode Absensi
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div class="button-disabled">
                                    Jadwal Tidak Aktif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty">
                    Belum ada jadwal mengajar untuk dosen ini.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
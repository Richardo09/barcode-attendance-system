<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Absensi - Barcode Attendance System</title>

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

        .icon {
            width: 64px;
            height: 64px;
            border-radius: 999px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 16px;
            font-size: 32px;
            font-weight: bold;
        }

        .icon-success {
            background: #dcfce7;
            color: #166534;
        }

        .icon-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .icon-already {
            background: #fef3c7;
            color: #92400e;
        }

        h1 {
            text-align: center;
            margin: 0 0 8px;
        }

        .message {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .info-box {
            background: #f9fafb;
            padding: 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.7;
            margin-top: 16px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-already {
            background: #fef3c7;
            color: #92400e;
        }

        .button-row {
            margin-top: 22px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .back-link {
            display: inline-block;
            padding: 11px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .dashboard-link {
            display: inline-block;
            padding: 11px 16px;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .device-box {
            word-break: break-word;
            background: #111827;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-top: 8px;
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

            .button-row {
                flex-direction: column;
            }

            .back-link,
            .dashboard-link,
            .logout-button {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Hasil Absensi</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <div class="container">
        <div class="card">
            @if ($status === 'success')
                <div class="icon icon-success">✓</div>
            @elseif ($status === 'already')
                <div class="icon icon-already">!</div>
            @else
                <div class="icon icon-error">×</div>
            @endif

            <h1>{{ $title }}</h1>

            <div class="message">
                {{ $message }}
            </div>

            @if ($student)
                <div class="info-box">
                    <strong>Mahasiswa:</strong> {{ $student->student_name }}<br>
                    <strong>NIM:</strong> {{ $student->nim }}<br>
                    <strong>Kelas Mahasiswa:</strong> {{ $student->class_name }}
                </div>
            @endif

            @if ($attendanceSession)
                <div class="info-box">
                    <strong>Mata Kuliah:</strong> {{ $attendanceSession->subject_name }}<br>
                    <strong>Kode:</strong> {{ $attendanceSession->subject_code }}<br>
                    <strong>Dosen:</strong> {{ $attendanceSession->lecturer_name }}<br>
                    <strong>Kelas Jadwal:</strong> {{ $attendanceSession->class_name }}<br>
                    <strong>Hari:</strong> {{ ucfirst($attendanceSession->day) }}<br>
                    <strong>Ruangan:</strong> {{ $attendanceSession->room ?? '-' }}<br>
                    <strong>Tanggal:</strong> {{ $attendanceSession->meeting_date }}<br>
                    <strong>QR Mulai:</strong> {{ $attendanceSession->start_time }}<br>
                    <strong>QR Berakhir:</strong> {{ $attendanceSession->end_time }}
                </div>
            @endif

            @if ($attendance)
                <div class="info-box">
                    <strong>Status Absen:</strong>

                    @if ($attendance->status === 'hadir')
                        <span class="badge badge-success">Hadir</span>
                    @else
                        <span class="badge badge-already">{{ $attendance->status }}</span>
                    @endif

                    <br>
                    <strong>Waktu Scan:</strong> {{ $attendance->scan_time }}<br>
                    <strong>IP Address:</strong> {{ $attendance->ip_address ?? '-' }}<br>
                    <strong>Device/Browser:</strong>
                    <div class="device-box">
                        {{ $attendance->user_agent ?? '-' }}
                    </div>
                </div>
            @endif

            <div class="button-row">
                <a href="{{ route('dashboard') }}" class="back-link">
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('dashboard') }}" class="dashboard-link">
                    Selesai
                </a>
            </div>
        </div>
    </div>
</body>
</html>
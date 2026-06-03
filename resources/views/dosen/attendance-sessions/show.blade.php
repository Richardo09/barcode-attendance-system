<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Absensi - Barcode Attendance System</title>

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
        .refresh-link {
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

        .refresh-link {
            background: #2563eb;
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

        .main-grid {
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

        h1 {
            text-align: center;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.5;
            text-align: center;
        }

        .qr-wrapper {
            display: flex;
            justify-content: center;
            margin: 24px 0;
        }

        .qr-box {
            background: white;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            max-width: 320px;
            width: 100%;
            box-sizing: border-box;
        }

        .qr-image {
            width: 100%;
            height: auto;
            display: block;
        }

        .info-box {
            background: #f9fafb;
            padding: 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.7;
            margin-top: 18px;
        }

        .code-box {
            word-break: break-all;
            background: #111827;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-open {
            background: #dcfce7;
            color: #166534;
        }

        .badge-closed {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-present {
            background: #dcfce7;
            color: #166534;
        }

        .note {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 18px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .summary-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 14px;
            text-align: center;
        }

        .summary-number {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .summary-label {
            color: #6b7280;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }

        .device-box {
            word-break: break-word;
            background: #111827;
            color: white;
            padding: 8px;
            border-radius: 8px;
            font-size: 12px;
            max-width: 280px;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 26px;
            background: #f9fafb;
            border-radius: 10px;
        }

        @media (max-width: 1100px) {
            .main-grid {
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
            .refresh-link,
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

            .qr-box {
                max-width: 280px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Barcode Absensi</div>

        <div class="navbar-actions">
            <a href="{{ route('dosen.schedules.index') }}" class="back-link">Kembali</a>

            <a href="{{ route('dosen.attendance-sessions.show', $attendanceSession->id) }}" class="refresh-link">
                Refresh Daftar
            </a>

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

        <div class="main-grid">
            <div class="card">
                <h1>QR Code Absensi</h1>

                <div class="subtitle">
                    Tampilkan QR Code ini agar mahasiswa dapat melakukan scan absensi.
                </div>

                <div class="qr-wrapper">
                    <div class="qr-box">
                        <img src="{{ $qrCodeImage }}" alt="QR Code Absensi" class="qr-image">
                    </div>
                </div>

                <div class="info-box">
                    <strong>Mata Kuliah:</strong> {{ $attendanceSession->subject_name }}<br>
                    <strong>Kode:</strong> {{ $attendanceSession->subject_code }}<br>
                    <strong>Kelas:</strong> {{ $attendanceSession->class_name }}<br>
                    <strong>Hari:</strong> {{ ucfirst($attendanceSession->day) }}<br>
                    <strong>Ruangan:</strong> {{ $attendanceSession->room ?? '-' }}<br>
                    <strong>Tanggal Pertemuan:</strong> {{ $attendanceSession->meeting_date }}<br>
                    <strong>Mulai:</strong> {{ $attendanceSession->start_time }}<br>
                    <strong>Berakhir:</strong> {{ $attendanceSession->end_time }}<br>
                    <strong>Status:</strong>

                    @if ($attendanceSession->status === 'open')
                        <span class="badge badge-open">OPEN</span>
                    @else
                        <span class="badge badge-closed">CLOSED</span>
                    @endif

                    <div class="code-box">
                        {{ $qrUrl }}
                    </div>
                </div>

                <div class="note">
                    Barcode ini aktif selama 1 menit sejak dibuat.
                    Dosen dapat menekan tombol <strong>Refresh Daftar</strong> untuk melihat mahasiswa yang baru absen.
                </div>
            </div>

            <div class="card">
                <h2>Daftar Mahasiswa Hadir</h2>

                <div class="subtitle" style="text-align: left;">
                    Daftar mahasiswa yang sudah berhasil scan QR Code pada sesi ini.
                </div>

                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="summary-number">{{ $totalStudents }}</div>
                        <div class="summary-label">Total Mahasiswa Kelas</div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-number">{{ $totalPresent }}</div>
                        <div class="summary-label">Sudah Hadir</div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-number">{{ max($totalStudents - $totalPresent, 0) }}</div>
                        <div class="summary-label">Belum Hadir</div>
                    </div>
                </div>

                @if (count($attendances) > 0)
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Status</th>
                                    <th>Waktu Scan</th>
                                    <th>IP Address</th>
                                    <th>Device/Browser</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $attendance->student_name }}</strong>
                                            <div class="small-text">NIM: {{ $attendance->nim }}</div>
                                            <div class="small-text">Email: {{ $attendance->student_email }}</div>
                                        </td>
                                        <td>
                                            @if ($attendance->status === 'hadir')
                                                <span class="badge badge-present">Hadir</span>
                                            @else
                                                <span class="badge badge-closed">{{ $attendance->status }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $attendance->scan_time }}</td>
                                        <td>{{ $attendance->ip_address ?? '-' }}</td>
                                        <td>
                                            <div class="device-box">
                                                {{ $attendance->user_agent ?? '-' }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">
                        Belum ada mahasiswa yang melakukan scan absensi.
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
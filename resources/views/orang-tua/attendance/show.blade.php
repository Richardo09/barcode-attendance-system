<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi Anak - Barcode Attendance System</title>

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
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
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

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
        }

        .summary-card {
            background: #f9fafb;
            padding: 14px;
            border-radius: 10px;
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
            min-width: 1000px;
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

        .badge-hadir {
            background: #dcfce7;
            color: #166534;
        }

        .badge-izin,
        .badge-sakit {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-alfa {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-session {
            background: #fef3c7;
            color: #92400e;
        }

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
            line-height: 1.4;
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
            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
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

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Detail Absensi Anak</div>

        <div class="navbar-actions">
            <a href="{{ route('orang-tua.attendance.index') }}" class="back-link">Kembali</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>{{ $subject->name }}</h1>

            <div class="subtitle">
                Kode Mata Kuliah: <strong>{{ $subject->code }}</strong><br>
                Anak: <strong>{{ $parentData->student_name }}</strong><br>
                NIM: <strong>{{ $parentData->nim }}</strong><br>
                Kelas: <strong>{{ $parentData->class_name }}</strong>
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-number">{{ $totalMeetings }}</div>
                    <div class="summary-label">Total Pertemuan</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $totalHadir }}</div>
                    <div class="summary-label">Hadir</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $totalIzin }}</div>
                    <div class="summary-label">Izin</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $totalSakit }}</div>
                    <div class="summary-label">Sakit</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $totalAlfa }}</div>
                    <div class="summary-label">Alfa / Belum Terpenuhi</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $percentage }}%</div>
                    <div class="summary-label">Persentase</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Riwayat Sesi Absensi</h2>

            <div class="subtitle">
                Detail ini menampilkan sesi absensi yang sudah pernah dibuat dosen untuk mata kuliah ini.
            </div>

            @if (count($sessions) > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Sesi</th>
                                <th>Dosen</th>
                                <th>Jadwal</th>
                                <th>Status Sesi</th>
                                <th>Status Anak</th>
                                <th>Waktu Scan</th>
                                <th>IP</th>
                                <th>Device/Browser</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sessions as $index => $session)
                                @php
                                    $statusAnak = $session->attendance_status ?? 'alfa';
                                    $badgeClass = 'badge-alfa';

                                    if ($statusAnak === 'hadir') {
                                        $badgeClass = 'badge-hadir';
                                    } elseif ($statusAnak === 'izin') {
                                        $badgeClass = 'badge-izin';
                                    } elseif ($statusAnak === 'sakit') {
                                        $badgeClass = 'badge-sakit';
                                    }
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>{{ $session->meeting_date }}</td>

                                    <td>{{ $session->lecturer_name }}</td>

                                    <td>
                                        {{ ucfirst($session->day) }}<br>
                                        <div class="small-text">
                                            Ruangan: {{ $session->room ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge badge-session">
                                            {{ $session->session_status }}
                                        </span>
                                        <div class="small-text">
                                            {{ $session->session_start_time }}
                                            -
                                            {{ $session->session_end_time }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $statusAnak }}
                                        </span>
                                    </td>

                                    <td>{{ $session->scan_time ?? '-' }}</td>

                                    <td>{{ $session->ip_address ?? '-' }}</td>

                                    <td>
                                        @if ($session->user_agent)
                                            <div class="device-box">
                                                {{ $session->user_agent }}
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    Belum ada sesi absensi yang dibuat dosen untuk mata kuliah ini.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
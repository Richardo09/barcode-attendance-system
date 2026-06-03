<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Anak - Barcode Attendance System</title>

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

        .report-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .report-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px;
            background: #ffffff;
        }

        .report-card h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .percentage {
            font-size: 34px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .percentage-good {
            color: #166534;
        }

        .percentage-warning {
            color: #92400e;
        }

        .percentage-danger {
            color: #991b1b;
        }

        .progress {
            width: 100%;
            height: 12px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .progress-bar {
            height: 100%;
            border-radius: 999px;
        }

        .progress-good {
            background: #22c55e;
        }

        .progress-warning {
            background: #f59e0b;
        }

        .progress-danger {
            background: #ef4444;
        }

        .detail {
            font-size: 14px;
            line-height: 1.7;
            color: #374151;
        }

        .status-note {
            margin-top: 12px;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
        }

        .status-good {
            background: #dcfce7;
            color: #166534;
        }

        .status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .status-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .detail-link {
            display: inline-block;
            width: 100%;
            margin-top: 14px;
            padding: 10px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            box-sizing: border-box;
            font-size: 14px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 30px;
            background: #f9fafb;
            border-radius: 12px;
        }

        @media (max-width: 1000px) {
            .report-grid {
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

            .report-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Absensi Anak</div>

        <div class="navbar-actions">
            <a href="{{ route('dashboard') }}" class="back-link">Kembali</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <h1>Rekap Absensi Anak</h1>

            <div class="subtitle">
                Orang Tua: <strong>{{ $parentData->parent_name }}</strong><br>
                Anak: <strong>{{ $parentData->student_name }}</strong><br>
                NIM: <strong>{{ $parentData->nim }}</strong><br>
                Kelas: <strong>{{ $parentData->class_name }}</strong>
            </div>

            <div class="info-box">
                Rekap dihitung dari total <strong>{{ $totalMeetings }} pertemuan</strong>.
                Yang dihitung memenuhi absensi adalah <strong>Hadir + Izin + Sakit</strong>.
            </div>

            @if (count($reports) > 0)
                <div class="report-grid">
                    @foreach ($reports as $report)
                        @php
                            $percentageClass = 'percentage-danger';
                            $progressClass = 'progress-danger';
                            $statusClass = 'status-danger';
                            $statusText = 'Absensi anak kurang. Perlu perhatian.';

                            if ($report->percentage >= 75) {
                                $percentageClass = 'percentage-good';
                                $progressClass = 'progress-good';
                                $statusClass = 'status-good';
                                $statusText = 'Absensi anak aman.';
                            } elseif ($report->percentage >= 50) {
                                $percentageClass = 'percentage-warning';
                                $progressClass = 'progress-warning';
                                $statusClass = 'status-warning';
                                $statusText = 'Absensi anak cukup, tapi masih perlu dijaga.';
                            }
                        @endphp

                        <div class="report-card">
                            <h2>{{ $report->subject_name }}</h2>

                            <div class="small-text">
                                Kode: {{ $report->subject_code }}
                            </div>

                            <div class="percentage {{ $percentageClass }}">
                                {{ $report->percentage }}%
                            </div>

                            <div class="progress">
                                <div 
                                    class="progress-bar {{ $progressClass }}" 
                                    style="width: {{ min($report->percentage, 100) }}%;"
                                ></div>
                            </div>

                            <div class="detail">
                                <strong>Total Pertemuan:</strong> {{ $report->total_meetings }}<br>
                                <strong>Hadir:</strong> {{ $report->total_hadir }}<br>
                                <strong>Izin:</strong> {{ $report->total_izin }}<br>
                                <strong>Sakit:</strong> {{ $report->total_sakit }}<br>
                                <strong>Total Dihitung:</strong> {{ $report->total_counted }}<br>
                                <strong>Alfa / Belum Terpenuhi:</strong> {{ $report->total_alfa }}
                            </div>

                            <div class="status-note {{ $statusClass }}">
                                {{ $statusText }}
                            </div>

                            <a 
                                href="{{ route('orang-tua.attendance.show', $report->subject_id) }}" 
                                class="detail-link"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty">
                    Belum ada data absensi anak.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
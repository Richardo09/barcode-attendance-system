<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Laporan Absensi - Barcode Attendance System</title>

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

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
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

        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 14px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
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

        .filter-button {
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
        }

        .action-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .print-button,
        .export-button {
            display: inline-block;
            padding: 11px 16px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
        }

        .print-button {
            background: #059669;
        }

        .export-button {
            background: #7c3aed;
        }

        .print-header {
            display: none;
            text-align: center;
            margin-bottom: 20px;
        }

        .print-header h1 {
            margin-bottom: 6px;
            font-size: 22px;
        }

        .print-header p {
            margin: 4px 0;
            font-size: 13px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            margin-bottom: 18px;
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
            min-width: 950px;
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

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
        }

        .percentage {
            font-weight: bold;
            font-size: 18px;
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

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-good {
            background: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 28px;
            background: #f9fafb;
            border-radius: 10px;
        }

        .signature-section {
            display: none;
            margin-top: 40px;
            width: 100%;
        }

        .signature-box {
            width: 260px;
            margin-left: auto;
            text-align: center;
            font-size: 13px;
        }

        .signature-space {
            height: 70px;
        }

        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-button {
                width: 100%;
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

        @media print {
            body {
                background: white;
                color: black;
            }

            .navbar,
            .filter-card,
            .action-row {
                display: none !important;
            }

            .container {
                padding: 0;
            }

            .card {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                margin: 0;
            }

            .print-header {
                display: block;
            }

            .signature-section {
                display: block;
            }

            .summary-grid {
                grid-template-columns: repeat(6, 1fr);
                gap: 8px;
            }

            .summary-card {
                border: 1px solid #d1d5db;
                background: white;
                padding: 8px;
            }

            .summary-number {
                font-size: 18px;
            }

            .summary-label {
                font-size: 11px;
                color: black;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
                font-size: 11px;
            }

            th,
            td {
                border: 1px solid #d1d5db;
                padding: 6px;
                font-size: 11px;
            }

            th {
                background: #f3f4f6 !important;
                color: black;
            }

            .small-text {
                color: black;
                font-size: 10px;
            }

            .badge {
                border: 1px solid #111827;
                background: white !important;
                color: black !important;
                padding: 3px 6px;
            }

            .percentage {
                font-size: 13px;
                color: black !important;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Admin Laporan Absensi</div>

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

        <div class="card filter-card">
            <h1>Laporan Absensi</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
            </div>

            <div class="info-box">
                Laporan dihitung berdasarkan total <strong>{{ $totalMeetings }} pertemuan</strong>.
                Yang dihitung memenuhi absensi adalah <strong>Hadir + Izin + Sakit</strong>.
            </div>

            <form action="{{ route('admin.attendance-reports.index') }}" method="GET">
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="class_id">Kelas</label>
                        <select id="class_id" name="class_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" {{ (string) $classId === (string) $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subject_id">Mata Kuliah</label>
                        <select id="subject_id" name="subject_id" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ (string) $subjectId === (string) $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="filter-button">
                        Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>

        @if ($selectedClass && $selectedSubject)
            <div class="card">
                <div class="print-header">
                    <h1>Laporan Absensi Mahasiswa</h1>
                    <p>Barcode Attendance System</p>
                    <p>
                        Kelas: <strong>{{ $selectedClass->name }}</strong> |
                        Mata Kuliah: <strong>{{ $selectedSubject->name }}</strong> |
                        Kode: <strong>{{ $selectedSubject->code }}</strong>
                    </p>
                    <p>Total Pertemuan: <strong>{{ $totalMeetings }}</strong></p>
                </div>

                <div class="action-row">
                    <button type="button" class="print-button" onclick="window.print()">
                        Cetak Laporan
                    </button>

                    <a 
                        href="{{ route('admin.attendance-reports.export-csv', ['class_id' => $classId, 'subject_id' => $subjectId]) }}"
                        class="export-button"
                    >
                        Export CSV
                    </a>
                </div>

                <h2>
                    Rekap {{ $selectedSubject->name }} - {{ $selectedClass->name }}
                </h2>

                <div class="subtitle">
                    Kode Mata Kuliah: <strong>{{ $selectedSubject->code }}</strong>
                </div>

                @if ($summary)
                    <div class="summary-grid">
                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['total_students'] }}</div>
                            <div class="summary-label">Mahasiswa</div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['total_hadir'] }}</div>
                            <div class="summary-label">Total Hadir</div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['total_izin'] }}</div>
                            <div class="summary-label">Total Izin</div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['total_sakit'] }}</div>
                            <div class="summary-label">Total Sakit</div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['total_counted'] }}</div>
                            <div class="summary-label">Total Dihitung</div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-number">{{ $summary['average_percentage'] }}%</div>
                            <div class="summary-label">Rata-rata</div>
                        </div>
                    </div>
                @endif

                @if (count($reports) > 0)
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Total Pertemuan</th>
                                    <th>Hadir</th>
                                    <th>Izin</th>
                                    <th>Sakit</th>
                                    <th>Alfa / Belum Terpenuhi</th>
                                    <th>Persentase</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reports as $index => $report)
                                    @php
                                        $percentageClass = 'percentage-danger';
                                        $badgeClass = 'badge-danger';
                                        $statusText = 'Kurang';

                                        if ($report->percentage >= 75) {
                                            $percentageClass = 'percentage-good';
                                            $badgeClass = 'badge-good';
                                            $statusText = 'Aman';
                                        } elseif ($report->percentage >= 50) {
                                            $percentageClass = 'percentage-warning';
                                            $badgeClass = 'badge-warning';
                                            $statusText = 'Cukup';
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <strong>{{ $report->student_name }}</strong>
                                            <div class="small-text">NIM: {{ $report->nim }}</div>
                                            <div class="small-text">Email: {{ $report->student_email }}</div>
                                        </td>

                                        <td>{{ $report->total_meetings }}</td>
                                        <td>{{ $report->total_hadir }}</td>
                                        <td>{{ $report->total_izin }}</td>
                                        <td>{{ $report->total_sakit }}</td>
                                        <td>{{ $report->total_alfa }}</td>

                                        <td>
                                            <span class="percentage {{ $percentageClass }}">
                                                {{ $report->percentage }}%
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge {{ $badgeClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="signature-section">
                        <div class="signature-box">
                            <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
                            <p>Admin</p>
                            <div class="signature-space"></div>
                            <p><strong>{{ $loginUser['name'] }}</strong></p>
                        </div>
                    </div>
                @else
                    <div class="empty">
                        Tidak ada mahasiswa pada kelas dan mata kuliah yang dipilih.
                    </div>
                @endif
            </div>
        @else
            <div class="card">
                <div class="empty">
                    Silakan pilih kelas dan mata kuliah terlebih dahulu untuk menampilkan laporan.
                </div>
            </div>
        @endif
    </div>
</body>
</html>
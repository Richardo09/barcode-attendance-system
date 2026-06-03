<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Surat Izin - Barcode Attendance System</title>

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
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1150px;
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

        textarea {
            width: 100%;
            min-height: 70px;
            padding: 9px 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            box-sizing: border-box;
            resize: vertical;
            margin-bottom: 8px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .file-link {
            display: inline-block;
            padding: 7px 10px;
            background: #2563eb;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .approve-button,
        .reject-button {
            width: 100%;
            padding: 9px 10px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .approve-button {
            background: #059669;
        }

        .reject-button {
            background: #dc2626;
        }

        .small-text {
            color: #6b7280;
            font-size: 13px;
            margin-top: 4px;
            line-height: 1.4;
        }

        .reason-box {
            max-width: 260px;
            line-height: 1.5;
        }

        .review-box {
            max-width: 280px;
            line-height: 1.5;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 26px;
            background: #f9fafb;
            border-radius: 10px;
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
        <div class="navbar-title">Validasi Surat Izin/Sakit</div>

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

        <div class="card">
            <h1>Daftar Pengajuan Izin/Sakit</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong><br>
                NIDN: <strong>{{ $lecturer->nidn }}</strong>
            </div>

            @if (count($permissionRequests) > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Alasan</th>
                                <th>File Bukti</th>
                                <th>Status</th>
                                <th>Catatan Review</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissionRequests as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong>{{ $item->student_name }}</strong>
                                        <div class="small-text">NIM: {{ $item->nim }}</div>
                                        <div class="small-text">Kelas: {{ $item->class_name }}</div>
                                        <div class="small-text">Email: {{ $item->student_email }}</div>
                                    </td>

                                    <td>
                                        <strong>{{ $item->subject_name }}</strong>
                                        <div class="small-text">Kode: {{ $item->subject_code }}</div>
                                        <div class="small-text">
                                            {{ ucfirst($item->day) }},
                                            {{ substr($item->start_time, 0, 5) }}
                                            -
                                            {{ substr($item->end_time, 0, 5) }}
                                        </div>
                                        <div class="small-text">Ruangan: {{ $item->room ?? '-' }}</div>
                                    </td>

                                    <td>{{ $item->request_date }}</td>

                                    <td>{{ ucfirst($item->type) }}</td>

                                    <td>
                                        <div class="reason-box">
                                            {{ $item->reason }}
                                        </div>
                                    </td>

                                    <td>
                                        <a 
                                            href="{{ asset('storage/' . $item->file_path) }}" 
                                            target="_blank" 
                                            class="file-link"
                                        >
                                            Lihat File
                                        </a>
                                    </td>

                                    <td>
                                        @if ($item->status === 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif ($item->status === 'approved')
                                            <span class="badge badge-approved">Diterima</span>
                                        @else
                                            <span class="badge badge-rejected">Ditolak</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="review-box">
                                            {{ $item->review_note ?? '-' }}

                                            @if ($item->reviewer_name)
                                                <div class="small-text">
                                                    Oleh: {{ $item->reviewer_name }}
                                                </div>
                                            @endif

                                            @if ($item->reviewed_at)
                                                <div class="small-text">
                                                    Pada: {{ $item->reviewed_at }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        @if ($item->status === 'pending')
                                            <form 
                                                action="{{ route('dosen.permissions.approve', $item->id) }}" 
                                                method="POST"
                                                onsubmit="return confirm('Terima pengajuan ini?')"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <textarea 
                                                    name="review_note" 
                                                    placeholder="Catatan opsional untuk mahasiswa"
                                                ></textarea>

                                                <button type="submit" class="approve-button">
                                                    Terima
                                                </button>
                                            </form>

                                            <form 
                                                action="{{ route('dosen.permissions.reject', $item->id) }}" 
                                                method="POST"
                                                onsubmit="return confirm('Tolak pengajuan ini?')"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <textarea 
                                                    name="review_note" 
                                                    placeholder="Wajib isi alasan penolakan"
                                                    required
                                                ></textarea>

                                                <button type="submit" class="reject-button">
                                                    Tolak
                                                </button>
                                            </form>
                                        @else
                                            <div class="small-text">
                                                Pengajuan sudah divalidasi.
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    Belum ada pengajuan izin/sakit untuk jadwal yang Anda ampu.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
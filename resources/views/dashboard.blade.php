<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barcode Attendance System</title>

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

        .logout-button:hover {
            background: #b91c1c;
        }

        .container {
            padding: 28px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .welcome-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .profile-photo {
            width: 88px;
            height: 88px;
            border-radius: 999px;
            object-fit: cover;
            border: 3px solid #e5e7eb;
            background: #f3f4f6;
            flex-shrink: 0;
        }

        .profile-placeholder {
            width: 88px;
            height: 88px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1e40af;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            font-weight: bold;
            border: 3px solid #e5e7eb;
            flex-shrink: 0;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .role {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1e40af;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .summary-number {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #2563eb;
        }

        .summary-label {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.4;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 18px;
        }

        .menu-card {
            display: block;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            text-decoration: none;
            color: #111827;
        }

        .menu-card:hover {
            transform: translateY(-2px);
            transition: 0.2s;
        }

        .menu-card h3 {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .menu-card p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 1100px) {
            .menu-grid,
            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .menu-grid,
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .welcome-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .menu-grid,
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 18px;
            }

            .welcome-card,
            .menu-card,
            .summary-card {
                padding: 18px;
            }

            .logout-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Barcode Attendance System</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <div class="container">
        @if (session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="welcome-card">
            @if (!empty($user['profile_photo']))
                <img 
                    src="{{ asset('storage/' . $user['profile_photo']) }}" 
                    alt="Foto Profil"
                    class="profile-photo"
                >
            @else
                <div class="profile-placeholder">
                    {{ strtoupper(substr($user['name'], 0, 1)) }}
                </div>
            @endif

            <div>
                <h1>Dashboard</h1>

                <p>Selamat datang, <strong>{{ $user['name'] }}</strong>.</p>
                <p>Email: <strong>{{ $user['email'] }}</strong></p>
                <p>Role: <span class="role">{{ $user['role'] }}</span></p>
            </div>
        </div>

        @if ($user['role'] === 'admin')
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_mahasiswa'] ?? 0 }}</div>
                    <div class="summary-label">Total Mahasiswa</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_dosen'] ?? 0 }}</div>
                    <div class="summary-label">Total Dosen</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_orang_tua'] ?? 0 }}</div>
                    <div class="summary-label">Total Orang Tua</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_jadwal'] ?? 0 }}</div>
                    <div class="summary-label">Total Jadwal</div>
                </div>
            </div>

            <div class="menu-grid">
                <a href="{{ route('admin.users.index') }}" class="menu-card">
                    <h3>Kelola User</h3>
                    <p>Admin dapat menambah dan menghapus user.</p>
                </a>

                <a href="{{ route('admin.lecturer-subjects.index') }}" class="menu-card">
                    <h3>Kelola Mata Kuliah</h3>
                    <p>Admin dapat menghubungkan mata kuliah dengan dosen.</p>
                </a>

                <a href="{{ route('admin.schedules.index') }}" class="menu-card">
                    <h3>Kelola Jadwal</h3>
                    <p>Admin dapat menyusun jadwal perkuliahan.</p>
                </a>

                <a href="{{ route('admin.attendance-reports.index') }}" class="menu-card">
                    <h3>Laporan Absensi</h3>
                    <p>Admin dapat melihat rekap absensi mahasiswa.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="menu-card">
                    <h3>Profil</h3>
                    <p>Admin dapat mengubah foto profil dan password akun.</p>
                </a>
            </div>
        @endif

        @if ($user['role'] === 'mahasiswa')
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_hadir'] ?? 0 }}</div>
                    <div class="summary-label">Total Hadir</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_izin'] ?? 0 }}</div>
                    <div class="summary-label">Total Izin</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_sakit'] ?? 0 }}</div>
                    <div class="summary-label">Total Sakit</div>
                </div>
            </div>

            <div class="menu-grid">
                <a href="{{ route('mahasiswa.attendance.scan-page') }}" class="menu-card">
                    <h3>Scan Absen</h3>
                    <p>Mahasiswa dapat scan barcode absensi dari dosen.</p>
                </a>

                <a href="{{ route('mahasiswa.permissions.index') }}" class="menu-card">
                    <h3>Upload Surat Izin/Sakit</h3>
                    <p>Mahasiswa dapat mengupload surat izin atau sakit.</p>
                </a>

                <a href="{{ route('mahasiswa.attendance.percentages') }}" class="menu-card">
                    <h3>Persentase Absensi</h3>
                    <p>Mahasiswa dapat melihat persentase absen per mata kuliah.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="menu-card">
                    <h3>Profil</h3>
                    <p>Mahasiswa dapat mengubah foto profil dan password akun.</p>
                </a>
            </div>
        @endif

        @if ($user['role'] === 'dosen')
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_jadwal'] ?? 0 }}</div>
                    <div class="summary-label">Jadwal Mengajar</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['surat_pending'] ?? 0 }}</div>
                    <div class="summary-label">Surat Pending</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_sesi'] ?? 0 }}</div>
                    <div class="summary-label">Sesi Absensi Dibuat</div>
                </div>
            </div>

            <div class="menu-grid">
                <a href="{{ route('dosen.schedules.index') }}" class="menu-card">
                    <h3>Buat Barcode Absensi</h3>
                    <p>Dosen dapat melihat jadwal mengajar sebelum membuat barcode absensi.</p>
                </a>

                <a href="{{ route('dosen.permissions.index') }}" class="menu-card">
                    <h3>Validasi Surat Izin</h3>
                    <p>Dosen dapat menerima atau menolak surat izin mahasiswa.</p>
                </a>

                <a href="{{ route('dosen.reschedules.index') }}" class="menu-card">
                    <h3>Ganti Jadwal</h3>
                    <p>Dosen dapat mengganti jadwal mata kuliah jika ada kendala.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="menu-card">
                    <h3>Profil</h3>
                    <p>Dosen dapat mengubah foto profil dan password akun.</p>
                </a>
            </div>
        @endif

        @if ($user['role'] === 'orang_tua')
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_hadir'] ?? 0 }}</div>
                    <div class="summary-label">Total Hadir Anak</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_izin'] ?? 0 }}</div>
                    <div class="summary-label">Total Izin Anak</div>
                </div>

                <div class="summary-card">
                    <div class="summary-number">{{ $summary['total_sakit'] ?? 0 }}</div>
                    <div class="summary-label">Total Sakit Anak</div>
                </div>
            </div>

            <div class="menu-grid">
                <a href="{{ route('orang-tua.attendance.index') }}" class="menu-card">
                    <h3>Absensi Anak</h3>
                    <p>Orang tua dapat memantau absensi mata kuliah anak.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="menu-card">
                    <h3>Profil</h3>
                    <p>Orang tua dapat mengubah foto profil dan password akun.</p>
                </a>
            </div>
        @endif
    </div>
</body>
</html>
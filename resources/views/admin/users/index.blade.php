<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Barcode Attendance System</title>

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
        .add-link {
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

        .logout-button,
        .delete-button {
            padding: 8px 14px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-button {
            background: #dc2626;
        }

        .delete-button {
            background: #dc2626;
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
            min-width: 860px;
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
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-admin {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-dosen {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-mahasiswa {
            background: #dcfce7;
            color: #166534;
        }

        .badge-orang-tua {
            background: #fef3c7;
            color: #92400e;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 24px;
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
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Kelola User</div>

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
                    <h1>Daftar User</h1>
                    <div class="subtitle">
                        Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
                    </div>
                </div>

                <a href="{{ route('admin.users.create') }}" class="add-link">
                    + Tambah User
                </a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="badge badge-admin">Admin</span>
                                    @elseif ($user->role === 'dosen')
                                        <span class="badge badge-dosen">Dosen</span>
                                    @elseif ($user->role === 'mahasiswa')
                                        <span class="badge badge-mahasiswa">Mahasiswa</span>
                                    @elseif ($user->role === 'orang_tua')
                                        <span class="badge badge-orang-tua">Orang Tua</span>
                                    @else
                                        {{ $user->role }}
                                    @endif
                                </td>
                                <td>{{ $user->created_at }}</td>
                                <td>
                                    @if ((int) $user->id !== (int) $loginUser['id'])
                                        <form 
                                            action="{{ route('admin.users.destroy', $user->id) }}" 
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus user ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-button">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">Belum ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
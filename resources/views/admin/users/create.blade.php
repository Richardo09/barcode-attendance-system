<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Barcode Attendance System</title>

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

        .back-link {
            display: inline-block;
            padding: 8px 14px;
            background: #374151;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .container {
            padding: 28px;
        }

        .card {
            max-width: 760px;
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        h2 {
            font-size: 18px;
            margin-top: 24px;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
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

        .info {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .full {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .button-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .submit-button {
            padding: 11px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-link {
            padding: 11px 16px;
            background: #6b7280;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .role-extra {
            display: none;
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

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: span 1;
            }

            .button-row {
                flex-direction: column;
            }

            .submit-button,
            .cancel-link {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-title">Tambah User</div>
        <a href="{{ route('admin.users.index') }}" class="back-link">Kembali</a>
    </div>

    <div class="container">
        <div class="card">
            <h1>Tambah User</h1>

            <div class="subtitle">
                Login sebagai: <strong>{{ $loginUser['name'] }}</strong>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="info">
                Untuk mahasiswa, akun orang tua akan dibuat otomatis dari form yang sama.
                Jadi admin tidak perlu menambahkan orang tua secara terpisah.
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="role">Jenis User</label>
                    <select id="role" name="role" required onchange="toggleRoleFields()">
                        <option value="">-- Pilih Jenis User --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="dosen" {{ old('role') === 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa + Orang Tua</option>
                    </select>
                </div>

                <h2>Data User</h2>

                <div class="form-grid">
                    <div class="form-group full">
                        <label for="name">Nama Lengkap</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input 
                            type="text" 
                            id="password" 
                            name="password" 
                            value="{{ old('password', 'password') }}" 
                            required
                        >
                    </div>
                </div>

                <div id="dosen-fields" class="role-extra">
                    <h2>Data Dosen</h2>

                    <div class="form-group">
                        <label for="nidn">NIDN Dosen</label>
                        <input 
                            type="text" 
                            id="nidn" 
                            name="nidn" 
                            value="{{ old('nidn') }}" 
                            placeholder="Contoh: D004"
                        >
                    </div>
                </div>

                <div id="mahasiswa-fields" class="role-extra">
                    <h2>Data Mahasiswa</h2>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nim">NIM Mahasiswa</label>
                            <input 
                                type="text" 
                                id="nim" 
                                name="nim" 
                                value="{{ old('nim') }}" 
                                placeholder="Contoh: MHS016"
                            >
                        </div>

                        <div class="form-group">
                            <label for="class_id">Kelas</label>
                            <select id="class_id" name="class_id">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h2>Data Orang Tua</h2>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="parent_name">Nama Orang Tua</label>
                            <input 
                                type="text" 
                                id="parent_name" 
                                name="parent_name" 
                                value="{{ old('parent_name') }}" 
                                placeholder="Contoh: Orang Tua Bima Saputra"
                            >
                        </div>

                        <div class="form-group">
                            <label for="parent_email">Email Orang Tua</label>
                            <input 
                                type="email" 
                                id="parent_email" 
                                name="parent_email" 
                                value="{{ old('parent_email') }}" 
                                placeholder="Contoh: ortu.bima@gmail.com"
                            >
                        </div>

                        <div class="form-group">
                            <label for="parent_password">Password Orang Tua</label>
                            <input 
                                type="text" 
                                id="parent_password" 
                                name="parent_password" 
                                value="{{ old('parent_password', 'password') }}"
                            >
                        </div>
                    </div>
                </div>

                <div class="button-row">
                    <button type="submit" class="submit-button">
                        Simpan User
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="cancel-link">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleRoleFields() {
            const role = document.getElementById('role').value;
            const dosenFields = document.getElementById('dosen-fields');
            const mahasiswaFields = document.getElementById('mahasiswa-fields');

            dosenFields.style.display = 'none';
            mahasiswaFields.style.display = 'none';

            if (role === 'dosen') {
                dosenFields.style.display = 'block';
            }

            if (role === 'mahasiswa') {
                mahasiswaFields.style.display = 'block';
            }
        }

        toggleRoleFields();
    </script>
</body>
</html>
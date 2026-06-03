<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barcode Attendance System</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 18px;
            box-sizing: border-box;
        }

        .card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .logo {
            width: 74px;
            height: 74px;
            margin: 0 auto 16px;
            display: block;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 24px;
            text-align: center;
            color: #111827;
        }

        .subtitle {
            margin-bottom: 24px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
            color: #111827;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .info {
            margin-top: 18px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
            font-size: 13px;
            color: #374151;
            line-height: 1.5;
        }

        .info p {
            margin: 4px 0;
        }

        .footer-text {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <img src="{{ asset('favicon.svg') }}" alt="Barcode Attendance System" class="logo">

            <h1>Login</h1>
            <div class="subtitle">Barcode Attendance System</div>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                    >
                </div>

                <button type="submit">Masuk</button>
            </form>

            <div class="info">
                <p><strong>Admin:</strong> admin@gmail.com</p>
                <p><strong>Dosen:</strong> andi.dosen@gmail.com</p>
                <p><strong>Mahasiswa:</strong> dimas@student.com</p>
                <p><strong>Orang Tua:</strong> ortu.dimas@gmail.com</p>
                <p><strong>Password:</strong> password</p>
            </div>

            <div class="footer-text">
                Sistem Absensi Barcode / QR Code
            </div>
        </div>
    </div>
</body>
</html>
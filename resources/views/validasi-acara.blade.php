<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Jadwal Acara</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #6366f1, #22d3ee);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0,0,0,.18);
        }

        h2 {
            text-align: center;
            color: #1e293b;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border-radius: 10px;
            border: 1px solid #c7d2fe;
        }

        input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.2);
        }

        button {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            background: linear-gradient(135deg, #22d3ee, #6366f1);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .hasil {
            margin-top: 22px;
            padding: 18px;
            border-radius: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border-left: 5px solid #22c55e;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 5px solid #ef4444;
        }

        .hasil p {
            margin: 6px 0;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Validasi Jadwal Acara</h2>

    <form method="POST" action="/validasi-acara">
        @csrf

        <div class="form-group">
            <label>Nama Acara</label>
            <input type="text" name="nama_acara" placeholder="Contoh: Seminar Teknologi" value="{{ $nama_acara }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai Acara</label>
            <input type="date" name="tanggal_mulai" value="{{ $mulai }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Selesai Acara</label>
            <input type="date" name="tanggal_selesai" value="{{ $selesai }}" required>
        </div>

        <button type="submit">Simpan Jadwal</button>
    </form>

    @if ($pesan)
        <div class="hasil {{ $status }}">
            <p><b>Nama Acara:</b> {{ $nama_acara }}</p>
            <p><b>Tanggal Mulai:</b> {{ $mulai }}</p>
            <p><b>Tanggal Selesai:</b> {{ $selesai }}</p>
            <p><b>Status:</b> {{ $pesan }}</p>
        </div>
    @endif
</div>

</body>
</html>

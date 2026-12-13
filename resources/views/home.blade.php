<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Rangga - Daftar Karyawan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; color: #1f2937; }
        .navbar { background: #212529; color: #ffffff; padding: 16px 32px; font-size: 18px; font-weight: 500; }
        .container { max-width: 960px; margin: 32px auto; padding: 0 16px; }
        .alert-success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; padding: 14px 18px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 6px; padding: 20px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; margin-bottom: 18px; border-bottom: 1px solid #e5e7eb; }
        .card-header h2 { margin: 0; font-size: 20px; font-weight: 600; }
        .btn-tambah { background: #0d6efd; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 5px; font-size: 14px; font-weight: 500; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #212529; color: #ffffff; text-align: left; padding: 12px 14px; font-size: 14px; }
        tbody td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .empty-row { text-align: center; background: #f3f4f6; color: #6b7280; padding: 16px; }
        .badge { display: inline-block; background: #0dcaf0; color: #000000; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="navbar">PT. Rangga</div>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h2>Daftar Karyawan</h2>
                <a href="/tambah" class="btn-tambah">Tambah</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pegawais as $pegawai)
                        <tr>
                            <td>{{ $pegawai->id }}</td>
                            <td><strong>{{ $pegawai->nama }}</strong></td>
                            <td><span class="badge">{{ $pegawai->posisi }}</span></td>
                            <td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">No data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

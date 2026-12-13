<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Rangga - Tambah Karyawan Baru</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; color: #1f2937; }
        .navbar { background: #212529; color: #ffffff; padding: 16px 32px; font-size: 18px; font-weight: 500; }
        .container { max-width: 720px; margin: 36px auto; padding: 0 16px; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 6px; padding: 24px 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-title { margin: 0 0 20px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb; font-size: 20px; font-weight: 600; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 5px; font-size: 14px; box-sizing: border-box; }
        .input-group { display: flex; }
        .input-prefix { background: #e9ecef; border: 1px solid #ced4da; border-right: none; border-radius: 5px 0 0 5px; padding: 10px 12px; font-size: 14px; color: #495057; display: flex; align-items: center; }
        .input-group input { border-radius: 0 5px 5px 0; }
        .hint { margin-top: 6px; font-size: 12px; color: #6c757d; }
        .error-box { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; padding: 10px 14px; border-radius: 5px; margin-bottom: 16px; font-size: 13px; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }
        .btn-batal { background: #6c757d; color: #ffffff; text-decoration: none; padding: 9px 16px; border-radius: 5px; font-size: 14px; font-weight: 500; }
        .btn-simpan { background: #0d6efd; color: #ffffff; border: none; padding: 9px 16px; border-radius: 5px; font-size: 14px; font-weight: 500; cursor: pointer; }
    </style>
</head>
<body>
    <div class="navbar">PT. Rangga</div>

    <div class="container">
        <div class="card">
            <h2 class="card-title">Tambah Karyawan Baru</h2>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/pegawai" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Ex: Budi Santoso" required>
                </div>

                <div class="form-group">
                    <label for="posisi">Posisi / Jabatan</label>
                    <select id="posisi" name="posisi" required>
                        <option value="" disabled {{ old('posisi') ? '' : 'selected' }}>Pilih Posisi</option>
                        <option value="Project Manager" {{ old('posisi') == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                        <option value="Backend Developer" {{ old('posisi') == 'Backend Developer' ? 'selected' : '' }}>Backend Developer</option>
                        <option value="Frontend Developer" {{ old('posisi') == 'Frontend Developer' ? 'selected' : '' }}>Frontend Developer</option>
                        <option value="QA Engineer" {{ old('posisi') == 'QA Engineer' ? 'selected' : '' }}>QA Engineer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gaji">Gaji (IDR)</label>
                    <div class="input-group">
                        <span class="input-prefix">Rp</span>
                        <input type="number" id="gaji" name="gaji" value="{{ old('gaji') }}" placeholder="Ex: 5000000" min="0" step="1" required>
                    </div>
                    <div class="hint">Masukkan angka saja tanpa titik atau koma.</div>
                </div>

                <div class="actions">
                    <a href="/" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

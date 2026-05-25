<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
</head>
<body>

<h2>Tambah Pasien untuk Dokter: {{ $dokter->nama }}</h2>

<form action="/pasien/{{ $dokter->id }}" method="POST">
    @csrf

    <label>Nama Pasien</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea>
    <br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jk">
        <option value="laki-laki">Laki-laki</option>
        <option value="perempuan">Perempuan</option>
    </select>
    <br><br>

    <label>Usia</label><br>
    <input type="number" name="usia" required>
    <br><br>

    <label>BPJS</label><br>
    <select name="is_bpjs">
        <option value="1">Ya</option>
        <option value="0">Tidak</option>
    </select>
    <br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
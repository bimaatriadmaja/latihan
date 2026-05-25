<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
</head>
<body>

<h2>Tambah Rekam Medis untuk pasien: {{ $pasien->nama }}</h2>

<form action="/rm/{{ $pasien->id }}" method="POST">
    @csrf

    <label>Keluhan</label><br>
    <input type="text" name="keluhan" required>
    <br><br>

    <label>Diagnosa</label><br>
    <textarea name="diagnosa" required></textarea>
    <br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
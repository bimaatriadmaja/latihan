<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
</head>
<body>

<h2>Edit Pasien</h2>

<form action="/pasien/{{ $p->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $p->nama }}" required>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required>{{ $p->alamat }}</textarea>
    <br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jk" required>
        <option value="laki-laki" {{ $p->jk == 'laki-laki' ? 'selected' : '' }}>
            Laki-laki
        </option>
        <option value="perempuan" {{ $p->jk == 'perempuan' ? 'selected' : '' }}>
            Perempuan
        </option>
    </select>
    <br><br>

    <label>Usia</label><br>
    <input type="number" name="usia" value="{{ $p->usia }}" required>
    <br><br>

    <label>BPJS</label><br>
    <select name="is_bpjs">
        <option value="1" {{ $p->is_bpjs ? 'selected' : '' }}>Ya</option>
        <option value="0" {{ !$p->is_bpjs ? 'selected' : '' }}>Tidak</option>
    </select>
    <br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
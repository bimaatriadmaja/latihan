<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        button {
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: darkred;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>
    <a href="/dokter">Kembali</a>
    <h2>detail dokter dan pasiennya</h2>
    <table>
        <tr>
            <th>Field</th>
            <th>Keterangan Dokter</th>
        </tr>
        <tr>
            <td>Nama</td>
            <td>{{ $dokter->nama }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>{{ $dokter->email }}</td>
        </tr>
        <tr>
            <td>Spesialis</td>
            <td>{{ $dokter->spesialis }}</td>
        </tr>
    </table>
    <br><br>

    <a href="/pasien/create/{{ $dokter->id }}">Tambah Pasien</a>
    <h2>Data Pasien Dokter: {{ $dokter->nama }}</h2>

    @if ($dokter->pasien->count() > 0)

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>JK</th>
                <th>Usia</th>
                <th>BPJS</th>
                <th>Aksi</th>
            </tr>

            @foreach ($dokter->pasien as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->jk }}</td>
                    <td>{{ $p->usia }}</td>
                    <td>
                        {{ $p->is_bpjs ? 'Ya' : 'Tidak' }}
                    </td>
                    <td>
                        <a href="/pasien/{{ $p->id }}">Detail</a>
                        <a href="/pasien/edit/{{ $p->id }}">Edit</a>
                        <form action="/pasien/{{ $p->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p><b>tidak ada data</b></p>

    @endif
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Rumah Sakit Sederhana</title>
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
    <h2>Tabel Dokter</h2>
    <br><br>
    <a href="/dokter/create">tambah dokter</a>
    <br><br>
    <table>
        <tr>
            <th>No.</th>
            <th>Nama Dokter</th>
            <th>Email</th>
            <th>Spesialis</th>
            <th>Aksi</th>
        </tr>
        @foreach ($data as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->email }}</td>
                <td>{{ $d->spesialis }}</td>
                <td>
                    <a href="{{ route('dokter.show', $d->id) }}">Detail</a>
                    {{-- <a href="/dokter/{{ $d->id }}">Detail</a> --}}
                    <a href="/dokter/{{ $d->id }}/edit">Edit</a>
                    <form action="/dokter/{{ $d->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin mau hapus dek')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>

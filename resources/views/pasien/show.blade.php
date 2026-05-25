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
    <a href="/pasien/{{ $dokter->id }}">Kembali</a>
    <h2>detail pasien dan dokternya</h2>
    <table>
        <tr>
            <th>Field</th>
            <th>Keterangan Pasien</th>
        </tr>
        <tr>
            <td>Nama</td>
            <td>{{ $pasien->nama }}</td>
        </tr>
        <tr>
            <td>Usia</td>
            <td>{{ $pasien->usia }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>{{ $pasien->jk }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>{{ $pasien->alamat }}</td>
        </tr>
        <tr>
            <td>BPJS</td>
            <td>{{ $pasien->is_bpjs ? "Ya" : "Tidak" }}</td>
        </tr>
        <tr>
            <td>Dokternya</td>
            <td>{{ $pasien->dokter->nama }}</td>
        </tr>
    </table>
    <br><br>


@if (!$pasien->rekammedis)
    <a href="/rm/create/{{ $pasien->id }}">
        Catat Rekam Medis
    </a>
@endif
    <h2>Data Rekam Medis dari Pasien: {{ $pasien->nama }}</h2>

    @if ($pasien->rekammedis)

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Aksi</th>
            </tr>

                <tr>
                    <td>{{ $pasien->rekammedis->keluhan }}</td>
                    <td>{{ $pasien->rekammedis->diagnosa }}</td>
                    <td>
                        <a href="/rm/edit/{{ $pasien->rekammedis->id }}">Edit</a>
                        <form action="/rm/{{ $pasien->rekammedis->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
        </table>
    @else
        <p><b>tidak ada data</b></p>

    @endif
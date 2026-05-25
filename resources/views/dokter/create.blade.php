<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Tambah dokter</h2>
    <form action="/dokter" method="POST">
        @csrf
        <label for="nama">Nama</label><br>
        <input type="text" name="nama">
        <br>
        <br>
        <label for="nama">Email</label><br>
        <input type="email" name="email">
        <br>
        <br>
        <label for="nama">Spesialis</label><br>
        <input type="text" name="spesialis">
        <br><br>
        <button type="submit">Buat</button>
    </form>
</body>
</html>
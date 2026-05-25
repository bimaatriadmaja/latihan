<!DOCTYPE html>
<html>
<head>
    <title>Edit Rekam Medis</title>
</head>
<body>

<h2>Edit Rekam Medis</h2>

<form action="/rm/{{ $rm->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Keluhan</label><br>
    <input type="text" name="keluhan" value="{{ $rm->keluhan }}" required>
    <br><br>

    <label>Diagnosa</label><br>
    <textarea name="diagnosa" required>{{ $rm->diagnosa }}</textarea>
    <br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
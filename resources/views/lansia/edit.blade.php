<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Lansia</title>
</head>
<body>

<h1>Edit Data Lansia</h1>

<a href="/lansia">Kembali</a>

<form action="/lansia/{{ $lansia->uuid }}" method="POST">
    @csrf
    @method('PUT')

    <br>
    Nama:
    <input type="text" name="nama" value="{{ $lansia->nama }}" required>

    <br><br>
    NIK:
    <input type="text" name="nik" value="{{ $lansia->nik }}" required>

    <br><br>
    Umur:
    <input type="text" name="umur" value="{{ $lansia->umur }}">

    <br><br>
    Alamat:
    <input type="text" name="alamat" value="{{ $lansia->alamat }}">

    <br><br>
    Latitude:
    <input type="text" name="latitude" value="{{ $lansia->latitude }}">

    <br><br>
    Longitude:
    <input type="text" name="longitude" value="{{ $lansia->longitude }}">

    <br><br>
    <button type="submit">Update</button>

</form>

</body>
</html>
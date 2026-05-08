<h1>Tambah Lansia</h1>

<form action="/lansia" method="POST">
@csrf

Nama: <input type="text" name="nama"><br>
Umur: <input type="text" name="umur"><br>
Alamat: <input type="text" name="alamat"><br>

Latitude: <input type="text" name="latitude"><br>
Longitude: <input type="text" name="longitude"><br>

<button type="submit">Simpan</button>

</form>
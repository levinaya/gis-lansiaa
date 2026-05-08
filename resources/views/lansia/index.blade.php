<!DOCTYPE html>
<html>
<head>
    <title>Data Lansia</title>
</head>
<body>

<h1>Data Lansia</h1>

<a href="/lansia/create">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Umur</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    @foreach($lansias as $l)
    <tr>
        <td>{{ $l->nama }}</td>
        <td>{{ $l->umur }}</td>
        <td>{{ $l->alamat }}</td>
        <td>
            <a href="/lansia/{{ $l->uuid }}/edit">Edit</a>

            <form action="/lansia/{{ $l->uuid }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<br>
<a href="/map">Lihat Peta</a>

</body>
</html>
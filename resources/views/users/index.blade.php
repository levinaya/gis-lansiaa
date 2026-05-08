<x-app-layout>

<div style="padding:30px;">

    <h1 style="font-size:30px; font-weight:bold;">
        Data User
    </h1>

    <br>

    <table border="1" width="100%" cellpadding="10" style="border-collapse:collapse; background:white;">

        <tr style="background:#1e293b; color:white;">
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <a href="/users/delete/{{ $u->id }}"
                   onclick="return confirm('Hapus user ini?')"
                   style="color:red;">
                   Hapus
                </a>
            </td>
        </tr>

        @endforeach

    </table>

    <br>

    <a href="/dashboard">← Kembali Dashboard</a>

</div>

</x-app-layout>
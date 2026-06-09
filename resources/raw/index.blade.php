<h1>Data Mahasiswa Raw SQL</h1>

@if(count($mahasiswa) > 0)
    <table border="1">
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>

        @foreach($mahasiswa as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->jurusan }}</td>
        </tr>
        @endforeach
    </table>
@else
    <p>Data masih kosong</p>
@endif
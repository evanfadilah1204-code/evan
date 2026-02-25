<h2>Data Siswa</h2>
<a href="{{ route('siswa.create') }}">Tambah Data</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Umur</th>
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>

    @foreach($siswa as $d)
    <tr>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->umur }}</td>
        <td>{{ $d->nilai }}</td>
        <td>
            <a href="{{ route('siswa.edit', $d->id) }}">Edit</a>
            
            <form action="{{ route('siswa.destroy', $d->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
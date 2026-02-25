<h2>Edit Data</h2>

<form action="/siswa/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')
    Nama: <input type="text" name="nama" value="{{ $data->nama }}"><br>
    Umur: <input type="number" name="umur" value="{{ $data->umur }}"><br>
    Nilai: <input type="text" name="nilai" value="{{ $data->nilai }}"><br>
    <button type="submit">Update</button>
</form>
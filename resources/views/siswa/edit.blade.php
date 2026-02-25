<h2>Edit Data Siswa</h2>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    Nama: <input type="text" name="nama" value="{{ $siswa->nama }}"><br><br>
    Umur: <input type="number" name="umur" value="{{ $siswa->umur }}"><br><br>
    Nilai: <input type="number" step="0.01" name="nilai" value="{{ $siswa->nilai }}"><br><br>

    <button type="submit">Update</button>
</form>
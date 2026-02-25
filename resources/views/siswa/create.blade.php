<h2>Tambah Data Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf

    Nama: <input type="text" name="nama"><br><br>
    Umur: <input type="number" name="umur"><br><br>
    Nilai: <input type="number" step="0.01" name="nilai"><br><br>

    <button type="submit">Simpan</button>
</form>
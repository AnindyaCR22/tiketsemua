<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket</title>
</head>
<body>
    <h1>Edit Tiket</h1>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tiket.update', $tiket->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            <label>Kategori</label><br>
            <select name="kategori_id">
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $tiket->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Nama</label><br>
            <input type="text" name="nama" value="{{ old('nama', $tiket->nama) }}">
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga" value="{{ old('harga', $tiket->harga) }}">
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok" value="{{ old('stok', $tiket->stok) }}">
        </p>

        <p>
            <label>Gambar</label><br>
            <input type="file" name="gambar">
        </p>

        <button type="submit">Update</button>
        <a href="{{ route('tiket.index') }}">Batal</a>
    </form>
</body>
</html>
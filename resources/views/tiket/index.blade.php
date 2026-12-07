<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tiket</title>
</head>
<body>
    <h1>Daftar Tiket</h1>

    <div>
        Login sebagai: <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->role }})
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    @if (session('sukses'))
        <p style="color:green">{{ session('sukses') }}</p>
    @endif

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('tiket.create') }}">+ Tambah Tiket</a>
    @endif

    <hr>
    <p>
        Jumlah tiket: <b>{{ $jumlahTiket }}</b> |
        Total stok: <b>{{ $totalStok }}</b> |
        Nilai stok: <b>Rp {{ number_format($nilaiStok, 0, ',', '.') }}</b>
    </p>

    <form action="{{ route('tiket.index') }}" method="GET">
        <input type="text" name="cari" placeholder="Cari nama..." value="{{ request('cari') }}">

        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>

        <select name="urut">
            <option value="">Terbaru</option>
            <option value="termahal" {{ request('urut') == 'termahal' ? 'selected' : '' }}>Harga tertinggi</option>
            <option value="termurah" {{ request('urut') == 'termurah' ? 'selected' : '' }}>Harga terendah</option>
        </select>

        <button type="submit">Terapkan</button>
        <a href="{{ route('tiket.index') }}">Reset</a>
    </form>
    <hr>
    <ul>
        @forelse ($tikets as $tiket)
            <li>
                @if ($tiket->gambar)
                    <img src="{{ asset('storage/' . $tiket->gambar) }}" width="60"><br>
                @endif

                {{ $tiket->nama }} ({{ $tiket->kategori->nama }})
                - Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                - Stok: {{ $tiket->stok }}

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('tiket.edit', $tiket->id) }}">Edit</a>

                    <form action="{{ route('tiket.destroy', $tiket->id) }}" method="POST" style="display:inline"
                        onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                @endif
            </li>
        @empty
            <li>Tidak ada tiket ditemukan.</li>
        @endforelse
    </ul>

    {{ $tikets->links() }}
</body>
</html>
@extends('layouts.main')

@section('title', 'Daftar Koleksi Buku')
@section('content')
<div class="m-3">
<a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah Buku</a>
</div>

@if (Session::has('pesan'))
    <div class="alert alert-success alert-dismissable fade show" role="alert"> 
        {{Session::get('pesan')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Tanggal Terbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($dataBuku as $index => $buku)
            <tr>
                <td>{{ $no + $index +1 }}</td>
                <td>{{ $buku->id }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->kategori }}</td>
                <td>Rp {{ number_format($buku->harga,0,',','.') }}</td>
                <td>{{ $buku->tgl_terbit->format('d/m/y') }}</td>
                <td>
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-in;ine">
                        @csrf
                        @method("DELETE")
                        
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(yakin ingin hapus?)">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="my-3">
    {{ $dataBuku->links() }}
</div>

<div class="container mt-4">
    <h2>Data Statistik Buku</h2>
    <ol>
        <li>Jumlah semua buku = {{ $totalBuku }}</li>
        <li>Total harga semua buku = Rp {{ number_format($totalHargaBuku, 0, ',', '.') }}</li>
        <li>Rata-Rata Harga Buku = {{ $avgHargaBuku }}</li>
    </ol>
</div>
@endsection
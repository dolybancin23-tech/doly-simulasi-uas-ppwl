@extends('layouts.main')

@section('title', 'Tambah Buku')

@section('content')
<h4 class="m-3">Tambah Buku Baru</h4>


@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error )
            <li>{{ $error }}</li>
            
        @endforeach

    </ul>
</div>
    
@endif

<form action="{{ route('buku.store') }}" method="POST" encytpe="multipart/form-data">
    @csrf

    <div class="mb-3 ">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select">
            <option value="">-- Pilih Kategori --</option>
            @foreach (['Sains', 'Agama', 'Sejarah', 'Novel'] as $kat )
                <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }} >{{ $kat }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal terbit</label>
        <input type="date" name="tgl_terbit" class="form-control" value={{ old('tgl_terbit') }}>
    </div>

    <div class="mb-3">
        <label class="form-label">Cover</label>
        <input type="file" name="cover" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
</form>


@endsection
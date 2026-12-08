@extends('layouts.main')

@section('title', 'Edit Buku')
@section('content')
<h4>Edit Data Buku</h4>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error )
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
    
@endif

<form action="{{ route('buku.update, $buku->id') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class='form-control' value="{{ old('judul', $buku->judul) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select">
            <option value="">-- Pilih Kategori --</option>
            @foreach (['Sains', 'Agama', 'Sejarah', 'Novel'] as $kat) 
                <option value="{{$kat}}" {{ old('kategori', $buku->kategori) == $kat ? 'selected' : '' }} " >
                    {{ $kat }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga', $buku->harga) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal terbit</label>
        <input type="date" name="tgl_terbit" class="form-control" value="{{ old('tgl_terbit', $buku->tgl_terbit->format('Y-m-d')) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Cover (kosongkan jika tak ingin mengganti)</label>
        @if ($buku->cover)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $buku->cover) }}" width="90" class="img-thumbnail">
            </div>
            
        @endif
        <input type="file" name="cover" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update Data</button>
    <a href="{{ route(buku.index) }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
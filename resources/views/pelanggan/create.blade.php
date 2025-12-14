@extends('layouts.app')
@section('content')
    <h3>Tambah Pelanggan</h3>


    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf


        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama') }}">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="hp" class="form-control @error('hp') is-invalid @enderror"
                value="{{ old('hp') }}">
            @error('hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection

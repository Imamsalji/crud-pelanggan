@extends('layouts.app')
@section('content')
    <h3>Ubah Pelanggan</h3>


    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf @method('PUT')


        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                value="{{ $pelanggan->nama }}">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ $pelanggan->email }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label">No HP</label>
            <input type="text" name="hp" class="form-control @error('hp') is-invalid @enderror"
                value="{{ $pelanggan->hp }}">
            @error('hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection

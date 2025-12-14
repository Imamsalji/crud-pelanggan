@extends('layouts.app')
@section('content')
    <h3>Detail Pelanggan</h3>


    <ul class="list-group">
        <li class="list-group-item"><strong>Nama:</strong> {{ $pelanggan->nama }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $pelanggan->email }}</li>
        <li class="list-group-item"><strong>HP:</strong> {{ $pelanggan->hp }}</li>
    </ul>


    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection

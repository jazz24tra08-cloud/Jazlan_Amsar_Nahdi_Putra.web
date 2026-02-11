@extends('layouts.app')

@section('content')
@include('includes.navbar')
<br>
<div class="container">
    <div class="card">
        <div class="card-header">
    <h2>Transaksi</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf
        <div class="card-body">

        <div class="mb-3">
            <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelanggan as $item)
                <option value="{{ $item->id }}">
                {{ $item->id }} - {{ $item->nama_pelanggan }}
                </option>
                @endforeach
                </select>

        </div>

        <div class="mb-3">
            <label for="tanggal_penjualan">Tanggal Penjualan</label>
            <input
            type="date"
            name="tanggal_penjualan"
            class="form-control @error('tanggal_penjualan') is-invalid @enderror"
            value="{{ old('tanggal_penjualan') }}"
            >
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
    </div>
</div>
@endsection
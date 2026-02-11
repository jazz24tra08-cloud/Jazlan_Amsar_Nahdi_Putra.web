@extends('layouts.app')

@section('content')
@include('includes.navbar')
<br>
<div class="container">
    <div class="card">
        <div class="card-header">
    <h2>Transaksi Barang</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
        @csrf
        @method('PUT')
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

        <div class="mb-3">
            <label for="tanggal_penjualan">Tanggal Penjualan</label>
            <input
            type="date"
            name="tanggal_penjualan"
            class="form-control @error('tanggal_penjualan') is-invalid @enderror"
            value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan) }}"
            >
        </div>

                            <div class="form-group d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                    Kembali
                                </a>
                            </div>
        </div>
    </form>
    </div>
</div>
@endsection
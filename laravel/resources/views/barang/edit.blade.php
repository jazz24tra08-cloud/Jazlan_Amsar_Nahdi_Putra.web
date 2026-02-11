@extends('layouts.app')

@section('content')
    @include('includes.navbar')
<br>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Edit Barang</h2>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('barang.update', $barang -> id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="nama_barang">Nama Barang</label>
                                <input
                                    type="text"
                                    name="nama_barang"
                                    class="form-control @error('nama_barang') is-invalid @enderror"
                                    value="{{ old('nama_barang', $barang->nama_barang) }}"
                                >
                                @error('nama_barang')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="harga_barang">Barang</label>
                                <input
                                    type="number"
                                    name="harga_barang"
                                    class="form-control @error('harga_barang') is-invalid @enderror"
                                    value="{{ old('harga_barang', $barang->harga_barang) }}"
                                >
                                @error('harga_barang')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                                    Kembali
                                </a>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
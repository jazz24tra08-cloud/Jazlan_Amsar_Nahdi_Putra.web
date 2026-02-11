@extends('layouts.app')
@section('content')
    @include('includes.navbar')
<br>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Tambah Barang</h2>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('barang.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="nama_barang">Nama Barang</label>
                                <input
                                    type="text"
                                    name="nama_barang"
                                    class="form-control @error('nama_barang') is-invalid @enderror"
                                    value="{{ old('nama_barang') }}"
                                >
                                @error('Nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                               <label for="harga_barang">Harga Barang</label>
                                <input
                                    type="number"
                                    name="harga_barang"
                                    class="form-control @error('harga_barang') is-invalid @enderror"
                                    value="{{ old('harga_barang') }}"
                                >
                                @error('Nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    Simpan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
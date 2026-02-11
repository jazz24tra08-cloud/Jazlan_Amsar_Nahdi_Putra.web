@extends('layouts.app')
@section('content')
    @include('includes.navbar')
<br>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Tambah Pelanggan</h2>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('pelanggan.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="nama_pelanggan">Nama Pelanggan</label>
                                <input
                                    type="text"
                                    name="nama_pelanggan"
                                    class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                    value="{{ old('nama_pelanggan') }}"
                                >
                                @error('Nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="alamat">Alamat</label>
                                <textarea
                                    name="alamat"
                                    rows="3"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                >{{ old('alamat') }}</textarea>
                                @error('alamat')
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
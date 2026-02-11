@extends('layouts.app')

@section('content')
    @include('includes.navbar')
<br>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-0">Edit Pelanggan</h2>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('pelanggan.update', $pelanggan -> id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="nama_pelanggan">Nama Pelanggan</label>
                                <input
                                    type="text"
                                    name="nama_pelanggan"
                                    class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                    value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                                >
                                @error('nama_pelanggan')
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
                                >{{ old('alamat', $pelanggan->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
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
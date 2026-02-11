@extends('layouts.app')

@section('content')
    @include('includes.navbar')
<br>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        Data Barang
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-end mb-3">
                            <a href="/barang/create" class="btn btn-secondary">
                                Tambah Barang
                            </a>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Harga Barang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barang as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_barang }}</td>
                                        <td>{{ $item->harga_barang }}</td>
                                        <td class="d-flex gap-2">
                                            <a href="{{ route('barang.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                            </a>

                                            <form action="{{ route('barang.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada data barang
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $barang->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

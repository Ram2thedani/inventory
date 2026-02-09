@extends('layouts.master')

@section('title', 'Create Barang')

@section('content')
    <h1>Index Barang</h1>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah</a>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Barang</th>
                    <th scope="col">Jenis Barang</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barang as $barang)
                    <tr class="">
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->Jenis->nama_jenis }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>{{ $barang->harga }}</td>
                        <td>
                            <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('barang.destroy', $barang->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger">Hapus</button>

                            </form>

                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>

@endsection

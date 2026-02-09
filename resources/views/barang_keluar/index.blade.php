@extends('layouts.master')

@section('title', 'Create barang_keluar')

@section('content')
    <h1>Index barang keluar</h1>
    <a href="{{ route('barang_keluar.create') }}" class="btn btn-primary">Tambah</a>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama barang</th>
                    <th scope="col">Tanggal keluar</th>
                    <th scope="col">Qty</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($barang_keluar as $barang_keluar)
                    <tr class="">
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $barang_keluar->Barang->nama_barang }}</td>
                        <td>{{ $barang_keluar->tanggal_keluar }}</td>
                        <td>{{ $barang_keluar->qty }}</td>

                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>

@endsection

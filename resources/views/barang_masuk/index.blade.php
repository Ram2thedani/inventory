@extends('layouts.master')

@section('title', 'Create barang_masuk')

@section('content')
    <h1>Index barang masuk</h1>
    <a href="{{ route('barang_masuk.create') }}" class="btn btn-primary">Tambah</a>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama barang</th>
                    <th scope="col">Tanggal masuk</th>
                    <th scope="col">Qty</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($barang_masuk as $barang_masuk)
                    <tr class="">
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $barang_masuk->Barang->nama_barang }}</td>
                        <td>{{ $barang_masuk->tanggal_masuk }}</td>
                        <td>{{ $barang_masuk->qty }}</td>

                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>

@endsection

@extends('layouts.master')

@section('title', 'Create jenis')

@section('content')
    <h1>Tambah data barang keluar</h1>
    <form action="{{ route('barang_keluar.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Nama Barang</label>
            <select class="form-select form-select-lg" name="id_barang" id="">
                <option selected>--Pilih Barang--</option>
                @foreach ($barang as $barang)
                    <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Tanggal keluar</label>
            <input type="date" class="form-control" name="tanggal_keluar" id="" aria-describedby="helpId"
                placeholder="" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Qty</label>
            <input type="number" class="form-control" name="qty" id="" aria-describedby="helpId"
                placeholder="" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>


    </form>

@endsection

@extends('layouts.master')

@section('title', 'Create Barang')

@section('content')
    <h1>Edit Barang</h1>
    <form action="{{ route('barang.update', $barang->id) }}" method="post">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama_barang" id="" aria-describedby="helpId" placeholder=""
                value="{{ $barang->nama_barang }}" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Jenis</label>
            <select class="form-select form-select-lg" name="id_jenis" id="">
                <option selected>-- Pilih Jenis --</option>
                @foreach ($jenis as $jenis)
                    <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                @endforeach

            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Harga</label>
            <input type="text" class="form-control" name="harga" id="" aria-describedby="helpId"
                placeholder="" value="{{ $barang->harga }}" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Stok</label>
            <input type="text" class="form-control" name="stok" id="" aria-describedby="helpId"
                placeholder="" value="{{ $barang->stok }}" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>


    </form>

@endsection

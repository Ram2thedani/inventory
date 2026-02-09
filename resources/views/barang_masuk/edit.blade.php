@extends('layouts.master')

@section('title', 'Create jenis')

@section('content')
    <h1>Edit jenis</h1>
    <form action="{{ route('jenis.update', $jenis->id) }}" method="post">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="" class="form-label">Nama jenis</label>
            <input type="text" class="form-control" name="nama_jenis" id="" aria-describedby="helpId" placeholder=""
                value="{{ $jenis->nama_jenis }}" />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>


    </form>

@endsection

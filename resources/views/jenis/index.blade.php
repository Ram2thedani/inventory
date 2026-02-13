@extends('layouts.master')

@section('title', 'Create jenis')

@section('content')
    <h1>Index jenis</h1>
    <a href="{{ route('jenis.create') }}" class="btn btn-primary">Tambah</a>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Jenis</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jenis as $jenis)
                    <tr class="">
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $jenis->nama_jenis }}</td>
                        <td>
                            <a href="{{ route('jenis.show', $jenis->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('jenis.destroy', $jenis->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin?')">Hapus</button>

                            </form>

                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>

@endsection

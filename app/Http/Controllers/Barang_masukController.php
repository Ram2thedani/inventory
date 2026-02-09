<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Barang_masuk;
use Illuminate\Http\Request;

class barang_masukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $barang_masuk = Barang_masuk::all();
        return view('barang_masuk.index', compact('barang_masuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        return view('barang_masuk.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        barang_masuk::create($request->all());

        Barang::where('id', $request->id_barang)
            ->increment('stok', $request->qty);
        return redirect(route('barang.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}
}

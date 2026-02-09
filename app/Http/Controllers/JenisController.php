<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenis = Jenis::all();
        return view('jenis.index', compact('jenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = Jenis::all();
        return view('jenis.create', compact('jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        jenis::create($request->all());
        return redirect(route('jenis.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jenis = jenis::find($id);

        return view('jenis.edit', compact('jenis'));
    }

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
    public function update(Request $request, string $id)
    {
        $jenis = jenis::findOrFail($id);
        $jenis->update($request->all());
        return redirect(route('jenis.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jenis = jenis::findorFail($id);
        $jenis->delete();
        return redirect(route('jenis.index'));
    }
}

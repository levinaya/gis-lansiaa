<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Illuminate\Http\Request;

class LansiaController extends Controller
{
    public function index()
    {
        $lansias = Lansia::all();

        return view('lansia.index', compact('lansias'));
    }

    public function create()
    {
        return view('lansia.create');
    }

    public function store(Request $request)
    {
        Lansia::create([

            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,

            // STATUS DEFAULT
            'status' => 'pending',

        ]);

        return redirect('/lansia')
            ->with('success', 'Data berhasil ditambah');
    }

    public function show($uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        return view('lansia.show', compact('lansia'));
    }

    public function edit($uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        return view('lansia.edit', compact('lansia'));
    }

    public function update(Request $request, $uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        $lansia->update($request->all());

        return redirect('/lansia')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($uuid)
    {
        Lansia::findOrFail($uuid)->delete();

        return redirect('/lansia')
            ->with('success', 'Data berhasil dihapus');
    }
}
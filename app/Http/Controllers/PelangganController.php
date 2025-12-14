<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan.index', compact('pelanggan'));
    }


    public function create()
    {
        return view('pelanggan.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:25',
            'email' => 'required|email',
            'hp' => 'required|numeric|digits_between:10,13'
        ]);


        Pelanggan::create($request->all());


        return redirect()->route('pelanggan.index')
            ->with('success', 'Data berhasil disimpan');
    }


    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.show', compact('pelanggan'));
    }


    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:25',
            'email' => 'required|email',
            'hp' => 'required|numeric|digits_between:10,13'
        ]);


        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());


        return redirect()->route('pelanggan.index')
            ->with('success', 'Data berhasil diubah');
    }


    public function destroy($id)
    {
        Pelanggan::findOrFail($id)->delete();


        return redirect()->route('pelanggan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}

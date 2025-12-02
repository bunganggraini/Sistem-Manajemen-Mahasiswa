<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Bunga;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::with(['matakuliah', 'bunga'])->get();
        return view('mahasiswa', ['data' => $data]);
    }

    public function create()
    {
        $matakuliahs = Matakuliah::all();
        $bungas = Bunga::all();

        return view('mahasiswa.add', compact('matakuliahs', 'bungas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nbi' => 'required',
            'nama' => 'required',
            'id_mk' => 'required',
            'id_prak' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_mahasiswa', 'public');
        }

        Mahasiswa::create($validated);

        return redirect('/mahasiswa');
    }

    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id); // lebih aman
        $matakuliahs = Matakuliah::all();
        $bungas = Bunga::all();
    
        return view('mahasiswa.edit', compact('data', 'matakuliahs', 'bungas'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nbi' => 'required',
            'nama' => 'required',
            'id_mk' => 'required',
            'id_prak' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_mahasiswa', 'public');
        }

        Mahasiswa::where('id', $request->id)->update($validated);

        return redirect('/mahasiswa');
    }

    public function delete($id)
    {
        Mahasiswa::find($id)->delete();
        return redirect('/mahasiswa');
    }
}
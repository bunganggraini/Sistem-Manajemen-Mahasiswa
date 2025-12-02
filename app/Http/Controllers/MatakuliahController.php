<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $data = Matakuliah::all();
        return view('matakuliah', ['data' => $data]);
    }

    public function store(Request $request)
    {
        $new = new Matakuliah();
        $new->nama_mk = $request->nama_mk;
        $new->sks = $request->sks;
        $new->dosen = $request->dosen;
        $new->kelas = $request->kelas;
        $new->save();

        return redirect('/matakuliah');
    }

    public function create()
    {
        return view('matakuliah.add');   
    }

    public function edit($id)
    {
        $data = Matakuliah::find($id);
        return view('matakuliah.edit', ['data' => $data]);
    }

    public function update(Request $request)
    {
        Matakuliah::where('id', $request->id)->update([
            'nama_mk' => $request->nama_mk,
            'sks' => $request->sks,
            'dosen' => $request->dosen,
            'kelas' => $request->kelas,
        ]);

        return redirect('/matakuliah');
    }

    public function delete($id)
    {
        Matakuliah::find($id)->delete();
        return redirect('/matakuliah');
    }
}

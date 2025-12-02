<?php

namespace App\Http\Controllers;
use App\Models\bunga;
use Illuminate\Http\Request;

class PAW140Controller extends Controller
{
    public function insertData(Request $request)
    {
        $new_data = new bunga();
        $new_data->nama = $request->nama;
        $new_data->nbi = $request->nbi;
        $new_data->kelas = $request->kelas;
        $new_data->praktikum = $request->praktikum;
        $new_data->sesi = $request->sesi;

        $new_data->save();
        return redirect('/dashboard');
    }

    public function adminHome()
    {
        $all_data = bunga::all();
        return view('/dashboard',['data'=> $all_data]);
    }

    public function editPage(Request $request)
    {
        $data = bunga::find($request->id);
        return view('edit', ['data' => $data]);
    }

    public function updateData(Request $request)
    {
        bunga::where('id',$request->id)->update(
            [
                'nama' => $request->nama,
                'nbi' => $request->nbi,
                'kelas' => $request->kelas,
                'praktikum' => $request->praktikum,
                'sesi' => $request->sesi,
            ]
            );
        return redirect('/dashboard');
    }

    public function deleteData($id)
    {
        $data = bunga::find($id);
        $data->delete();
        return redirect('/dashboard');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\VisiMisiTujuan;
use Illuminate\Http\Request;

class VisiMisiTujuanController extends Controller
{
    public function index()
    {
        $data = VisiMisiTujuan::first();
        return view('visi_misi_tujuan.index', compact('data'));
    }

    public function edit()
    {
        $data = VisiMisiTujuan::first();
        return view('visi_misi_tujuan.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
            'tujuan' => 'required',
        ]);

        $data = VisiMisiTujuan::first();

        if (!$data) {
            $data = new VisiMisiTujuan();
        }

        $data->visi = $request->visi;
        $data->misi = $request->misi;
        $data->tujuan = $request->tujuan;
        $data->save();

        return redirect()->route('visi_misi_tujuan.index')->with('success', 'Data berhasil diperbarui');
    }
}
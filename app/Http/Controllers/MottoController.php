<?php

namespace App\Http\Controllers;

use App\Models\Motto;
use Illuminate\Http\Request;

class MottoController extends Controller
{
    public function index()
    {
        $data = Motto::first();
        return view('motto.index', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required'
        ]);

        $data = Motto::first();

        if (!$data) {
            Motto::create($request->all());
        } else {
            $data->update($request->all());
        }

        return back()->with('success', 'Motto berhasil diperbarui');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sejarah;   

class SejarahController extends Controller
{
    public function index()
    {
        $data = Sejarah::first();
        return view('sejarah.index', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'isi' => 'required'
        ]);

        $data = Sejarah::first();

        if (!$data) {
            Sejarah::create([
                'isi' => $request->isi
            ]);
        } else {
            $data->update([
                'isi' => $request->isi
            ]);
        }

        return back()->with('success', 'Sejarah berhasil diperbarui');
    }
}
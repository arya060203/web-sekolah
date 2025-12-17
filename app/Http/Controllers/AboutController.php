<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data = About::first();
        return view('about.index', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'content' => 'required',
        ]);

        $about = About::first();

        if (!$about) {
            About::create([
                'content' => $request->content,
            ]);
        } else {
            $about->update([
                'content' => $request->content,
            ]);
        }

        return back()->with('success', 'Data About berhasil diperbarui');
    }
}
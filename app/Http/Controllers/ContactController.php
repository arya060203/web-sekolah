<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $data = Contact::first();
        return view('contact.index', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
        ]);

        $data = Contact::first();

        if (!$data) {
            Contact::create($request->all());
        } else {
            $data->update($request->all());
        }

        return back()->with('success', 'Kontak berhasil diperbarui');
    }
}
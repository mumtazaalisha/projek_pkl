<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

public function uploadFoto(Request $request)
{
    $request->validate([
        'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $path = $request->file('foto')->store('foto_user','public');

    $user = Auth::user();
    $user->foto = 'storage/'.$path;
    $user->save();

    return back()->with('success','Foto berhasil diupload');
}

public function updateKontak(Request $request)
{
    $request->validate([
        'phone' => 'nullable|string|max:20',
        'alamat' => 'nullable|string|max:255',
    ]);

    $user = Auth::user();
    $user->phone = $request->phone;
    $user->alamat = $request->alamat;
    $user->save();

    return back()->with('success', 'Data berhasil diperbarui!');
}

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormData;
use App\Models\Pekerja;
use Illuminate\Support\Facades\Auth;



class PekerjaController extends Controller
{
    // Tampilkan semua form pekerjaan
    public function show($jenis = null)
    {
        $jenisList = [
            'anak',
            'bersih',
            'kebun',
            'kurir',
            'laundry',
            'masak'
        ];

        $viewName = 'pekerja.' . $jenis; // Misal: 'pekerja.laundry'
return view($viewName, compact('jenisList','jenis'));
    }

    // Simpan data form
    public function store(Request $request)
{
    $request->validate([
        'nama'=>'required',
        'tanggal_lahir'=>'required',
        'email'=>'required|email',
        'hp'=>'required',
        'alamat'=>'required',
        'posisi'=>'required',
        'skill'=>'required',
        'tentang'=>'required',
        'foto'=>'required|file|image',
        'cv'=>'required|file|mimes:pdf,doc,docx'
    ]);

    FormData::create([
        'user_id' => Auth::id(),
        'nama' => $request->nama,
        'tanggal_lahir' => $request->tanggal_lahir,
        'email' => $request->email,
        'hp' => $request->hp,
        'alamat' => $request->alamat,
        'posisi' => $request->posisi,
        'skill' => $request->skill,
        'tentang' => $request->tentang,
        'foto' => $request->foto,
        'cv' => $request->cv,
    ]);

    return redirect()->route('pekerja.success');

}



    public function destroy($id)
{
    $data = Pekerja::findOrFail($id);
    $data->delete();

    return redirect()->back()->with('success', 'Data berhasil dihapus');
}

public function edit($id)
{
    $data = Pekerja::findOrFail($id);
    return view('pekerja.edit', compact('data'));
}

public function update(Request $request, $id)
{
    $pekerja = Pekerja::findOrFail($id);

    $validated = $request->validate([
        'nama'   => 'required|string|max:255',
        'email'  => 'required|email|max:255|unique:pekerjas,email,' . $id,
        'hp'     => 'required|numeric',
        'posisi' => 'required|string|max:100',
    ]);

    $pekerja->update($validated);

    return redirect()->route('admin.dashboard')
           ->with('success', 'Data berhasil diperbarui!');
}


public function dashboard() {
    $pekerja = Pekerja::all(); // Ambil semua data pekerja
    return view('admin.dashboard', compact('pekerja'));
}


}

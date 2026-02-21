<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    public function index()
    {
        return Pekerjaan::all();
    }

    public function store(Request $request)
    {
        return Pekerjaan::create([
            'nama_pekerjaan' => $request->nama_pekerjaan
        ]);
    }

    public function show($id)
    {
        return Pekerjaan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = Pekerjaan::findOrFail($id);
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        Pekerjaan::destroy($id);
        return response()->json(['message'=>'deleted']);
    }

    
}


<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pekerja;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pekerja = Pekerja::all();
        return view('admin.dashboard', compact('pekerja'));
    }

    public function edit($id)
    {
        $data = Pekerja::findOrFail($id);
        return view('admin.pekerja.edit', compact('data'));
    }
}

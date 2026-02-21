<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    

public function index()
{
    $form_data = DB::table('form_data')
        ->where('user_id', Auth::id())
        ->get();

    return view('home', compact('form_data'));
}
}

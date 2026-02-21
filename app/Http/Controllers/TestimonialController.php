<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required',
        ]);

        Testimonial::create([
            'nama' => $request->nama,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Testimoni berhasil dikirim!');
    }

    public function index()
{
    $testimonials = Testimonial::orderBy('rating', 'desc')->latest()->get();
    return view('home', compact('testimonials'));
}
}

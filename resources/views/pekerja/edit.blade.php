@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/theme.css') }}" rel="stylesheet" />

<section class="py-5">

<div class="bg-holder d-none d-sm-block"
style="background-image:url({{ asset('img/illustrations/hero-bg.png') }});background-position:right top;background-size:contain;">
</div>

<div class="container">

<div class="row align-items-center">

<!-- ILLUSTRASI -->
<div class="col-md-6 text-center mb-4">
<img src="{{ asset('img/illustrations/passion.png') }}" class="img-fluid" width="400">
</div>

<!-- FORM -->
<div class="col-md-6">

<div class="card shadow-lg border-0 rounded-4">
<div class="card-body p-4">

<h3 class="fw-bold mb-4">✏️ Edit Data Pekerja</h3>

<form action="{{ route('pekerja.update', $data->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="nama" class="form-control rounded-pill"
value="{{ $data->nama }}">
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control rounded-pill"
value="{{ $data->email }}">
</div>

<div class="mb-3">
<label class="form-label">No HP</label>
<input type="text" name="hp" class="form-control rounded-pill"
value="{{ $data->hp }}">
</div>

<div class="mb-3">
<label class="form-label">Posisi</label>
<input type="text" name="posisi" class="form-control rounded-pill"
value="{{ $data->posisi }}">
</div>

<button type="submit"
class="btn btn-primary w-100 rounded-pill shadow">
💾 Update Data
</button>

</form>

</div>
</div>

</div>
</div>
</div>
</section>

@endsection

@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f6f8fc;
    font-family:system-ui;
}

/* HEADER */
.header-modern{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

/* CARD STAT */
.stat-card{
    border:none;
    border-radius:18px;
    padding:20px;
    background:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    transition:0.2s;
}

.stat-card:hover{
    transform:translateY(-4px);
}

/* TABLE CARD */
.card-modern{
    border:none;
    border-radius:20px;
    background:white;
    box-shadow:0 15px 40px rgba(0,0,0,0.06);
}

/* TABLE */
.table thead{
    background:#f1f4ff;
}

.table td{
    vertical-align:middle;
}

/* BUTTON */
.btn-modern{
    border-radius:10px;
    padding:5px 12px;
    font-size:13px;
}

.btn-wa{
    background:#25D366;
    color:white;
}

.btn-wa:hover{
    background:#1ebe5d;
    color:white;
}

</style>

<div class="container py-4">

<!-- HEADER -->
<div class="header-modern">
    <div>
        <h3 class="fw-bold mb-0">🚀 Admin Startup Dashboard</h3>
        <small class="text-muted">Manajemen Data Pekerja Modern</small>
    </div>
</div>

<!-- STAT -->
<div class="row mb-4">

<div class="col-md-4">
<div class="stat-card">
<h6>Total Pendaftar</h6>
<h3 class="fw-bold">{{ count($pekerja) }}</h3>
</div>
</div>

<div class="col-md-4">
<div class="stat-card">
<h6>Posisi Unik</h6>
<h3 class="fw-bold">{{ $pekerja->pluck('posisi')->unique()->count() }}</h3>
</div>
</div>

<div class="col-md-4">
<div class="stat-card">
<h6>Data Masuk</h6>
<h3 class="fw-bold">{{ $pekerja->count() }}</h3>
</div>
</div>

</div>

<!-- TABLE -->
<div class="card card-modern p-4">

<div class="table-responsive">

<table class="table align-middle">

<thead>
<tr>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
<th>Posisi</th>
<th>CV</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($pekerja as $item)
<tr>

<td class="fw-semibold">{{ $item->nama }}</td>
<td>{{ $item->email }}</td>
<td>{{ $item->hp }}</td>

<td>
<span class="badge bg-primary-subtle text-primary">
{{ $item->posisi }}
</span>
</td>

<td>
@if($item->cv)
<a href="{{ asset('storage/'.$item->cv) }}"
   class="btn btn-sm btn-primary btn-modern"
   download>
<i class="fa fa-download"></i>
</a>
@endif
</td>

<td class="d-flex gap-2">

<a href="{{ route('pekerja.edit',$item->id) }}"
   class="btn btn-warning btn-modern">
<i class="fa fa-pen"></i>
</a>

<form action="{{ route('pekerja.destroy',$item->id) }}"
      method="POST"
      onsubmit="return confirm('Yakin hapus data?')">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-modern">
<i class="fa fa-trash"></i>
</button>

</form>

<a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$item->hp) }}"
   target="_blank"
   class="btn btn-wa btn-modern">
<i class="fab fa-whatsapp"></i>
</a>

</td>

</tr>
@endforeach


</tbody>

</table>

</div>
</div>

</div>

@endsection

@extends('layouts.app')

@section('content')

@php use Illuminate\Support\Str; @endphp


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== HERO DASHBOARD ===== */
.dashboard-hero{
    background: linear-gradient(135deg,#0dcaf0,#0d6efd);
    border-radius:20px;
    color:white;
    padding:40px;
    position:relative;
    overflow:hidden;
}
.dashboard-hero img{
    position:absolute;
    right:20px;
    bottom:0;
    height:160px;
}

/* ===== CARD HOVER ===== */
.hover-card{
    transition:0.3s ease;
    border-radius:18px;
}
.hover-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* ===== PROFILE CARD ===== */
.profile-card{
    border-radius:20px;
}

/* ===== JOB BADGE ===== */
.job-badge{
    background:#e7f1ff;
    color:#0d6efd;
    font-size:12px;
    padding:5px 10px;
    border-radius:20px;
}

/* ===== EMPTY STATE ===== */
.empty-state{
    text-align:center;
    padding:40px;
}
.empty-state img{
    height:120px;
    opacity:0.85;
}
</style>

@if(session('success'))
<script>
alert("{{ session('success') }}");
</script>
@endif


<div class="container py-5">

    <!-- HERO DASHBOARD -->
    <div class="dashboard-hero mb-4">
        <h3 class="fw-bold mb-2">
            Halo, {{ Auth::user()->name }} 👋
        </h3>
        <p class="mb-0">
            Selamat datang di dashboard pekerja. Pantau profil dan pekerjaan kamu di sini.
        </p>

        <img src="{{ asset('img/illustrations/feature.png') }}">
    </div>

    <div class="row">

        <!-- ===================== -->
        <!-- PROFIL USER -->
        <!-- ===================== -->
        <div class="col-md-4 mb-4">
            <div class="card profile-card shadow-sm border-0 hover-card">
                <div class="card-body text-center">

                    <form action="{{ route('upload.foto') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- FOTO PROFIL (klik untuk upload) -->
    <label for="fotoInput" style="cursor:pointer;">
        <img src="{{ Auth::user()->foto ?? asset('img/default-user.png') }}"
             class="rounded-circle mb-3 shadow"
             width="120"
             height="120">
    </label>

    <!-- INPUT FILE (disembunyikan) -->
    <input type="file"
           name="foto"
           id="fotoInput"
           accept="image/*"
           style="display:none;"
           onchange="this.form.submit();">

</form>

                    <h5 class="fw-bold">{{ Auth::user()->name }}</h5>

                    <hr>

                    <p class="text-muted small">{{ Auth::user()->email }}</p>

                </div>
            </div>
        </div>

        <!-- ===================== -->
        <!-- PEKERJAAN USER -->
        <!-- ===================== -->
<div class="col-md-8">
<div class="card shadow-sm border-0 hover-card">
<div class="card-body">

<h5 class="fw-bold mb-3">💼 Pekerjaan yang Dipilih</h5>

@forelse($form_data as $data)

<div class="card mb-3 shadow-sm border-0">
<div class="card-body">

<h6 class="fw-bold text-primary mb-2">
{{ strtoupper($data->posisi) }}
</h6>

<p class="mb-1">
<b>🛠 Skill:</b> {{ $data->skill }}
</p>

<p class="mb-0 text-muted">
<b>📋 Pengalaman:</b> {{ $data->tentang }}
</p>

</div>
</div>

@empty
<div class="text-center text-muted py-4">
Belum ada pekerjaan yang dilamar.
</div>
@endforelse


</div>
</div>
</div>





    </div>
</div>

@endsection

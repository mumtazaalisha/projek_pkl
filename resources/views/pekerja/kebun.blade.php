<!DOCTYPE html>
<html>
<head>
<title>Formulir Pendaftaran Tukang Kebun</title>

<!-- ✅ DIPERBAIKI (WAJIB AGAR RESPONSIVE DI HP) -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    background:#f4f7fb;
    font-family:sans-serif;
}

.form-section{
    padding:60px 15px;
}

/* ✅ DIPERBAIKI */
.form-wrapper{
    width:100%; /* TAMBAHAN */
    max-width:700px;
    margin:auto;
    background:white;
    border-radius:18px;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
    padding:40px;
}

/* ✅ TAMBAHAN KHUSUS MOBILE */
@media (max-width: 576px){
    .form-wrapper{
        padding:20px; /* padding lebih kecil agar tidak kepotong */
        border-radius:12px;
    }

    h3{
        font-size:18px; /* judul lebih kecil */
    }

    h5{
        font-size:15px;
    }

    .form-control,
    .form-select{
        font-size:14px;
    }
}

.form-illustration{
    text-align:center;
    margin-bottom:25px;
}

.form-illustration img{
    max-width:30px;
}

.form-control,
.form-select{
    border-radius:10px;
}

/* BUTTON UNGU MODERN */
.btn-gradient{
    background: linear-gradient(135deg, #64c864, #003921);
    border: none;
    color: white;
    padding:10px 20px;
    border-radius:30px;
    transition:0.3s;
}

.btn-gradient:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(44, 191, 66, 0.4);
}

/* Style error */
.error-field {
    background-color: #fff8f8;
    border: 2px solid #dc3545 !important;
    border-radius: 4px;
}

.error-message {
    color: #dc3545;
    font-size: 12px;
    margin-top: 5px;
    padding-left: 5px;
}
</style>

</head>

<body>

<section class="form-section">
<div class="form-wrapper">

<div class="form-illustration">
<img src="{{ asset('img/hijau.jpeg') }}">
</div>

<h3 class="fw-bold mb-4 text-center">
Formulir Pendaftaran Tukang Kebun
</h3>

<form method="POST" action="{{ route('pekerja.store') }}" enctype="multipart/form-data" novalidate>
@csrf

<h5>Informasi Data Diri Pelamar</h5>

<div class="mb-2">
<input type="text" name="nama"
class="form-control @error('nama') is-invalid @enderror"
placeholder="Nama Lengkap"
value="{{ old('nama') }}" required>
</div>

<div class="mb-2">
<input type="date" name="tanggal_lahir"
class="form-control @error('tanggal_lahir') is-invalid @enderror"
value="{{ old('tanggal_lahir') }}" required>
</div>

<div class="mb-2">
<input type="email" name="email"
class="form-control @error('email') is-invalid @enderror"
placeholder="Email Aktif"
value="{{ old('email') }}" required>
</div>

<div class="mb-2">
<input type="text" name="hp"
class="form-control @error('hp') is-invalid @enderror"
placeholder="Nomor Hp Aktif"
value="{{ old('hp') }}" required>
</div>

<div class="mb-2">
<textarea name="alamat"
class="form-control @error('alamat') is-invalid @enderror"
placeholder="Alamat Domisili Saat Ini" required>{{ old('alamat') }}</textarea>
</div>

<h5>Posisi Pekerjaan</h5>

<div class="mb-2">
<select name="posisi"
class="form-select @error('posisi') is-invalid @enderror" required>

<option value="" disabled selected>-- Pilih Posisi --</option>
<option {{ old('posisi')=='Tukang Kebun Harian'?'selected':'' }}>Tukang Kebun Harian</option>
<option {{ old('posisi')=='Tukang Kebun Tetap (Full Time)'?'selected':'' }}>Tukang Kebun Tetap (Full Time)</option>
<option {{ old('posisi')=='Tukang Kebun Part Time'?'selected':'' }}>Tukang Kebun Part Time</option>
<option {{ old('posisi')=='Perawat Taman & Landscape'?'selected':'' }}>Perawat Taman & Landscape</option>
<option {{ old('posisi')=='Staff Pemeliharaan Tanaman Hias'?'selected':'' }}>Staff Pemeliharaan Tanaman Hias</option>
<option {{ old('posisi')=='Tukang Potong Rumput'?'selected':'' }}>Tukang Potong Rumput</option>
<option {{ old('posisi')=='Ahli Perawatan Pohon & Tanaman Besar'?'selected':'' }}>Ahli Perawatan Pohon & Tanaman Besar</option>
<option {{ old('posisi')=='Staff Penyiraman & Pemupukan'?'selected':'' }}>Staff Penyiraman & Pemupukan</option>
<option {{ old('posisi')=='Tukang Kebun Perumahan'?'selected':'' }}>Tukang Kebun Perumahan</option>
<option {{ old('posisi')=='Tukang Kebun Perkantoran / Gedung'?'selected':'' }}>Tukang Kebun Perkantoran / Gedung</option>
<option {{ old('posisi')=='Tukang Kebun Villa / Hotel'?'selected':'' }}>Tukang Kebun Villa / Hotel</option>

</select>
</div>

<div class="mb-2">
<input type="text" name="skill"
class="form-control @error('skill') is-invalid @enderror"
placeholder="Keahlian yang Dimiliki"
value="{{ old('skill') }}" required>
</div>

<div class="mb-2">
<textarea name="tentang"
class="form-control @error('tentang') is-invalid @enderror"
placeholder="Ceritakan pengalaman Anda saat berkebun!" required>{{ old('tentang') }}</textarea>
</div>

<h5>Upload Foto dan CV Anda</h5>

<div class="mb-2">
<input type="file" name="foto" placeholder="foto"
class="form-control @error('foto') is-invalid @enderror" required>
</div>

<div class="mb-3">
<input type="file" name="cv"
class="form-control @error('cv') is-invalid @enderror" required>
</div>

<button type="submit" class="btn btn-gradient w-100">
Kirim 
</button>

</form>
</div>
</section>

</body>
</html>

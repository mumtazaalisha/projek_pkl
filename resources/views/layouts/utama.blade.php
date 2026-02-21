@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ===============================================-->
<!--    Favicons-->
<!-- ===============================================-->
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/favicons/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicons/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicons/favicon-16x16.png') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicons/favicon.ico') }}">
<link rel="manifest" href="{{ asset('img/favicons/manifest.json') }}">
<meta name="msapplication-TileImage" content="{{ asset('img/favicons/mstile-150x150.png') }}">
<meta name="theme-color" content="#ffffff">

<!-- ===============================================-->
<!--    Stylesheets-->
<!-- ===============================================-->
<link href="{{ asset('css/theme.css') }}" rel="stylesheet" />

<!-- ========== PERBAIKAN 1: CSS Tambahan untuk Responsif ========== -->
<style>
/* Fix untuk button login dan register */
.navbar .nav-item:last-child .nav-link {
    padding-right: 0;
}

/* Memperbaiki jarak antar button login/register */
.d-flex.align-items-center.gap-2 {
    gap: 10px !important;
}

/* Fix untuk bentrok teks dan gambar di hero section */
@media (max-width: 768px) {
    .bg-holder.d-none.d-sm-block {
        opacity: 0.3 !important; /* Mengurangi opacity background di mobile */
    }
    
    .min-vh-75.min-vh-md-100 {
        min-height: 60vh !important;
    }
    
    /* Memastikan teks tetap terbaca */
    #home .container .row .col-md-7 {
        background: rgba(255, 255, 255, 0.56);
        padding: 30px;
        border-radius: 20px;
        margin-top: 20px;
    }
}

/* Fix untuk input search */
.input-group {
    position: relative;
}

.input-box-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    pointer-events: none; /* Agar icon tidak mengganggu input */
}

.form-control.rounded-pill {
    padding-right: 50px !important; /* Memberi ruang untuk icon */
}

.no-break {
  white-space: nowrap;
}

#home {
  position: relative;
  overflow: hidden; /* penting biar nggak scroll horizontal */
}

#hero-walk-wrapper {
  position: relative;
  height: 250px; /* tinggi area jalan */
  overflow: hidden;
}

.hero-walk {
  position: absolute;
  bottom: 0;
  left: -200px;
  max-width: 220px;
  animation: walkAcross 3s linear infinite;
}

@keyframes walkAcross {
  from {
    left: -200px;
  }
  to {
    left: 100%;
  }
}
</style>

<section class="py-0" id="home">
    <div class="bg-holder d-none d-sm-block" style="background-image:url({{ asset('img/illustrations/hero-bg.png') }});background-position:right top;background-size:contain;">
    </div>
    <!--/.bg-holder-->

    <div class="bg-holder d-sm-none" style="background-image:url({{ asset('img/illustrations/hero-bg.png') }});background-position:right top;background-size:contain;">
    </div>
    <!--/.bg-holder-->

    <div class="container">
        <div class="row align-items-center min-vh-75 min-vh-md-100">
            <div class="col-md-7 col-lg-6 py-6 text-sm-start text-center">
                <h1 class="mt-6 mb-sm-4 display-2 fw-semi-bold lh-sm fs-4 fs-lg-6 fs-xxl-8">Find your job better <br class="d-block d-lg-none d-xl-block" />and faster</h1>
                <p class="mb-4 fs-1">
Temukan pekerjaan Anda dengan lebih baik
dan lebih cepat disini !!!</p>
                
<div id="hero-walk-wrapper">
    <video class="hero-walk" autoplay loop muted playsinline>
        <source src="{{ asset('img/animation/hero_float_updown_transparent.webm') }}" type="video/webm">
    </video>
</div>
            </div>
        </div>
    </div>
</section>

<!-- section about us -->
<section class="py-5" id="about-us">
    <div class="bg-holder" style="background-image:url({{ asset('img/illustrations/bg.png') }});background-position:left top;background-size:initial;margin-top:-180px;">
    </div>
    <!--/.bg-holder-->

    <div class="container">
        <div class="row flex-center">
            <div class="col-md-5 order-md-0 text-center text-md-start">
                <img class="img-fluid mb-4" src="{{ asset('img/illustrations/passion.png') }}" width="450" alt="Find your passion" />
            </div>
            <div class="col-md-5 text-center text-md-start">
                <h6 class="fw-bold fs-2 fs-lg-3 display-3 lh-sm">Find your passion and<br />achieve success</h6>
                <p class="my-4 pe-xl-8">
Carilah pekerjaan yang sesuai dengan minat dan bakat Anda. Gaji tinggi bukanlah prioritas utama. Yang terpenting, Anda dapat bekerja sesuai dengan keinginan hati Anda...</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================-->
<!-- <section> tujuan/ benefit ============================-->
<section class="py-0">
    <div class="container">
        <section class="py-8">
            <div class="container">
                <div class="row flex-center">
                    <div class="col-md-5 order-md-1 text-center text-md-end">
                        <img class="img-fluid mb-4" src="{{ asset('img/illustrations/jobs.png') }}" width="450" alt="Million of jobs" />
                    </div>
                    <div class="col-md-5 text-center text-md-start">
                        <h6 class="fw-bold fs-2 fs-lg-3 display-3 lh-sm">Million of jobs, finds <br> the one thats right for you</h6>
                        <p class="my-4 pe-xl-8">Bangun karier impian Anda dengan peluang kerja terbaik dari berbagai perusahaan terpercaya.Progress kecil yang konsisten adalah fondasi untuk hasil luar biasa nanti!</p>
                    </div>
                </div>
            </div>
            <!-- end of .container-->
        </section>
    </div>
    <!-- end of .container-->
</section>

<!-- section jobs -->
<section class="py-5" id="jobs"> 
    <div class="bg-holder d-none d-sm-block" style="background-image:url({{ asset('img/illustrations/category-bg.png') }});background-position:right top;background-size:200px 320px;"> 
    </div> 
    <!--/.bg-holder--> 
    <div class="container"> 
        <div class="row justify-content-center"> 
            <div class="col-md-9 col-lg-6 text-center mb-3"> 
                <h5 class="fw-bold fs-3 fs-lg-5 lh-sm mb-3">Browse jobs by category</h5> 
                <p class="mb-5">Pilih dari daftar kategori terpopuler</p> 
            </div> 
        </div> 
        <div class="row flex-center h-100"> 
            <div class="col-10 col-xl-9"> 
                <div class="row"> 
                    @php
$categories = [
    ['slug' => 'bersih',  'name' => 'Petugas Kebersihan',  'positions' => 100, 'image' => 'bersih.png'],
    ['slug' => 'masak',   'name' => 'Juru Masak',   'positions' => 100, 'image' => 'masak.png'],
    ['slug' => 'anak',    'name' => 'Pengasuh Anak',    'positions' => 100, 'image' => 'anak.png'],
    ['slug' => 'kurir',   'name' => 'Kurir Lokal',   'positions' => 100, 'image' => 'kurir.png'],
    ['slug' => 'laundry', 'name' => 'Petugas Laundry', 'positions' => 100, 'image' => 'laundry.png'],
    ['slug' => 'kebun',   'name' => 'Tukang Kebun',   'positions' => 100, 'image' => 'kebun.png'],
];
@endphp

<div class="row">
@foreach($categories as $category)
    <div class="col-sm-6 col-lg-4 pb-lg-6 px-lg-4 pb-4">
        <a href="{{ route('pekerja.show', $category['slug']) }}" style="text-decoration: none; color: inherit;">
            <div class="card py-4 shadow-sm h-100 hover-top">
                <div class="text-center">
                    <img src="{{ asset('img/illustrations/' . $category['image']) }}" height="120" alt="{{ $category['name'] }}" />
                    <div class="card-body px-2">
                        <h6 class="fw-bold fs-1 heading-color">{{ $category['name'] }}</h6>
                        <p class="mb-0 card-text">{{ $category['positions'] }} open position</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
@endforeach
</div>

                </div> 
            </div> 
        </div> 
    </div> 
</section>

<!-- ============================================-->
<!-- <section> begin ============================-->
<section class="py-8">
    <div class="container">
        <div class="row flex-center">
            <div class="col-md-5 order-md-1 text-center text-md-end">
                <img class="img-fluid mb-4" src="{{ asset('img/illustrations/feature.png') }}" width="450" alt="Over 10,000 companies" />
            </div>
            <div class="col-md-5 text-center text-md-start">
                <h6 class="fw-bold fs-2 fs-lg-3 display-3 lh-sm">Over 10,000 top <br> companies join with us</h6>
                <p class="my-4 pe-xl-8">
Posting kini menyertakan integrasi langsung dengan platform CRM &amp; & akuntansi dan ERP utama, serta API terbuka yang memungkinkan Anda untuk berintegrasi dengan sistem bisnis Anda secara lancar. </p>
            </div>
        </div>
    </div>
    <!-- end of .container-->
</section>




<!-- <section> close ============================-->
      <!-- ============================================-->


      <section class="py-0"><img class="w-100" src="{{ asset('img/illustrations/come-on-join.png') }}" alt="" />
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12 text-center">
              <h6 class="fw-bold fs-3 fs-lg-5 lh-sm">Come on, join with <span class="no-break">us!</span></h6>
              <p>
Buat akun dan ajak temanmu </p>
            </div>
          </div>
        </div>
      </section>


<br>

<style>
          /* ================= CAREER SECTION ================= */

.career-section {
  padding: 100px 0;
  background: linear-gradient(135deg, #89CFF0, #B6E0FE, #EAF6FF);
  font-family: 'Poppins', sans-serif;
}

.container {
  width: 90%;
  max-width: 1200px;
  margin: auto;
}

.section-header {
  text-align: center;
  margin-bottom: 60px;
}

.section-header h2 {
  font-size: 36px;
  font-weight: 700;
  color: #2c2c2c;
}

.section-header p {
  color: #555;
  margin-top: 10px;
}

.career-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.career-card {
  background: #ffffff;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
}

.career-card:hover,
.career-card-7:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.number {
  font-size: 14px;
  font-weight: 600;
  color: #0066ff;
  letter-spacing: 2px;
}

.career-card h3,
.career-card-7 h3 {
  margin: 10px 0 15px;
  font-size: 20px;
  color: #333;
}

.career-card ul,
.career-card-7 ul {
  padding-left: 18px;
  margin-bottom: 15px;
}

.career-card ul li,
.career-card-7 ul li {
  margin-bottom: 8px;
  color: #555;
}

.highlight {
  font-size: 14px;
  font-weight: 500;
  color: #2c78ea;
}

/* ===== CARD 07 (TENGAH) ===== */
.career-card-7 {
  background: #ffffff;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  grid-column: 1 / -1;
  max-width: 350px;
  margin: 0 auto;
  width: 100%;
}

.card-span-img {
    width: 100px;           /* ukuran card bulat */
    height: 100px;          /* ukuran card bulat */
    border-radius: 50%;     /* bikin bulat sempurna */
    overflow: hidden;       /* crop bagian gambar yang keluar */
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f0f0f0;    /* optional, background saat gambar belum load */
}

.card-span-img img {
    width: 100%;            /* agar gambar mengikuti card */
    height: 100%;
    object-fit: cover;      /* tetap proporsional & crop sesuai card */
}

/* ================= CAREER TIPS SECTION ================= */
</style>
<section class="career-section">
  <div class="container">
    <div class="section-header">
      <h2>
Career Success Tips</h2>
      <p>Langkah strategis untuk membangun karir yang terarah dan berkembang.</p>
    </div>

    <div class="career-grid">

      <div class="career-card">
        <span class="number">01</span>
        <h3>Kenali Diri & Tujuanmu</h3>
        <ul>
          <li>Pahami kelebihan dan kekuranganmu.</li>
          <li>Tentukan tujuan jangka pendek & panjang.</li>
          <li>Tanyakan: ingin dikenal sebagai apa?</li>
        </ul>
        <p class="highlight">Tanpa arah, kamu akan mudah merasa jalan di tempat.</p>
      </div>

      <div class="career-card">
        <span class="number">02</span>
        <h3>Tingkatkan Skill</h3>
        <ul>
          <li>Upgrade hard skill.</li>
          <li>Latih soft skill (komunikasi & leadership).</li>
          <li>Ikuti kursus & belajar mandiri.</li>
        </ul>
        <p class="highlight">Skill relevan hari ini bisa usang dalam 3–5 tahun.</p>
      </div>

      <div class="career-card">
        <span class="number">03</span>
        <h3>Bangun Personal Branding</h3>
        <ul>
          <li>Aktif di platform profesional.</li>
          <li>Tampilkan portofolio.</li>
          <li>Jaga reputasi & etika kerja.</li>
        </ul>
        <p class="highlight">Dipromosikan karena dipercaya, bukan hanya pintar.</p>
      </div>

      <div class="career-card">
        <span class="number">04</span>
        <h3>Perluas Networking</h3>
        <ul>
          <li>Bangun relasi profesional.</li>
          <li>Jangan hanya datang saat butuh.</li>
          <li>Ikut komunitas & event.</li>
        </ul>
        <p class="highlight">Banyak peluang datang dari relasi.</p>
      </div>

      <div class="career-card">
        <span class="number">05</span>
        <h3>Mental Growth</h3>
        <ul>
          <li>Jangan takut salah.</li>
          <li>Terima kritik sebagai pembelajaran.</li>
          <li>Fokus pada solusi.</li>
        </ul>
        <p class="highlight">Yang berkembang adalah yang mau belajar.</p>
      </div>

      <div class="career-card">
        <span class="number">06</span>
        <h3>Kelola Waktu & Disiplin</h3>
        <ul>
          <li>Tepat waktu.</li>
          <li>Prioritaskan pekerjaan penting.</li>
          <li>Hindari procrastination.</li>
        </ul>
        <p class="highlight">Disiplin kecil = hasil besar.</p>
      </div>

      <div class="career-card-7">
        <span class="number">07</span>
        <h3>Jaga Keseimbangan Hidup</h3>
        <ul>
          <li>Hindari burnout.</li>
          <li>Luangkan waktu untuk diri & keluarga.</li>
          <li>Karir adalah marathon.</li>
        </ul>
        <p class="highlight">Kesuksesan tanpa kesehatan tidak berarti.</p>
      </div>

    </div>
  </div>
</section>

<!-- ================= END CAREER TIPS SECTION ================= -->

<!-- section testimonials -->
<section class="py-8" id="testimonials">
    <div class="container-lg">
        <div class="row flex-center">
            <div class="col-md-11 col-lg-6 col-xl-4 col-xxl-5">
                <h6 class="fs-3 fs-lg-4 lh-sm">{{ __('Testimonials') }}</h6>
            </div>
            <div class="col-lg-4 position-relative mt-n5 mt-md-n4">
                <a class="carousel-control-prev carousel-icon z-index-2" href="#carouselExampleDark" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">{{ __('Previous') }}</span>
                </a>
                    <a class="carousel-control-next carousel-icon z-index-2" href="#carouselExampleDark" role="button" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">{{ __('Next') }}</span>
                    </a>
                </div>
        </div>
        <div class="row flex-center">
            <div class="col-xl-10 px-0">
                <div class="carousel slide pt-6" id="carouselExampleDark" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="10000">
                            <div class="row h-100 m-lg-7 mx-3 mt-6 mx-md-4 my-md-7">
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/arab.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('james_an@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Website ini sangat membantu saya menemukan pekerjaan yang sesuai dengan keahlian dan pengalaman saya.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/wo.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('tan.sakura@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                    
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Saya suka Jobest, platformnya mudah digunakan, kerjanya fantastis, dan hasilnya selalu bagus!') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/men.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('carlos.men@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Berkat website ini, saya berhasil mendapatkan pekerjaan pertama setelah lulus kuliah.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="2000">
                            <div class="row h-100 m-lg-7 mx-3 mt-6 mx-md-4 my-md-7">
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/cina.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('amhass@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
                                                    <li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Tampilannya sudah cukup baik, tetapi versi mobile masih bisa ditingkatkan agar lebih nyaman digunakan.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/itu.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('de_lucas@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Lowongan yang tersedia cukup relevan dan terupdate, meskipun masih ada beberapa detail yang bisa diperbaiki.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/bisa.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('shawarma@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
<li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
<li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Website ini cukup membantu, namun respon dari beberapa perusahaan terkadang membutuhkan waktu lebih lama.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="row h-100 m-lg-7 mx-3 mt-6 mx-md-4 my-md-7">
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/topi.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('daniel.kim@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
    <svg class="bi bi-star" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="none" stroke="#FF974D" stroke-width="1.5" viewBox="0 0 16 16">
        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 
                 3.523-3.356c.33-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73z"/>
    </svg>
</li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Tampilannya sudah cukup baik, tetapi versi mobile masih bisa ditingkatkan agar lebih nyaman digunakan.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/man.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('phie_dbois@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Luar biasa! Dalam waktu singkat saya mendapat panggilan interview dan akhirnya diterima kerja. Website ini benar-benar efektif dan sangat membantu.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-8 mb-md-0">
                                    <div class="card card-span h-100 shadow-lg">
                                        <div class="card-span-img"><img src="{{ asset('img/gallery/hijab.jpg') }}" alt="" /></div>
                                        <div class="card-body d-flex flex-column flex-center py-6">
                                            <p class="card-text text-center text-1000 px-4">{{ __('oliveira.br@gmail.com') }}</p>
                                            <div class="my-4">
                                                <ul class="list-unstyled list-inline">
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                        </svg>
                                                    </li>
                                                    <li class="list-inline-item me-0">
                                                        <svg class="bi bi-star-fill" xmlns="http://www.w3.org/2000/svg" width="28" height="26" fill="#FF974D" viewBox="0 0 16 16">
                                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"> </path>
                                                        </svg>
                                                    </li>
                                                </ul>
                                            </div>
                                            <p class="card-text text-center text-1000 px-4">{{ __('Pelayanannya sangat memuaskan, lowongan selalu terbaru dan relevan. Saya merasa prosesnya cepat, jelas, dan profesional dari awal hingga akhir.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-5 bg-primary-gradient position-relative">
    <div class="bg-holder" style="background-image:url({{ asset('img/illustrations/footer-bg.png') }});background-position:center;background-size:cover;">
    </div>

    <div class="container position-relative">
        <!-- TESTIMONIALS / KOMENTAR PELANGGAN -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">
Provide your experience ⭐</h3>
                        <form action="{{ route('testimonials.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Anda</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select" required>
                                    <option value="">Pilih Rating</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                    <option value="2">⭐⭐ (2)</option>
                                    <option value="1">⭐ (1)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Komentar</label>
                                <textarea name="komentar" class="form-control" rows="4" placeholder="Tulis komentar Anda..." required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- END TESTIMONIALS -->

        <!-- FOOTER MENU -->
        <div class="row justify-content-lg-between">
            <div class="col-6 col-sm-4 col-lg-auto mb-3">
                <h5 class="mb-5 text-white">{{ __('CATEGORIES') }}</h5>
                <ul class="list-unstyled mb-md-4 mb-lg-0">
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('IOS Developers') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Front-End Developers') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('UX Designers') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('UI Designers') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Content Writer') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Program & Tech') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-sm-4 col-lg-auto mb-3">
                <h5 class="mb-5 text-white">{{ __('COMMUNITY') }}</h5>
                <ul class="list-unstyled mb-md-4 mb-lg-0">
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Events') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Blog') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Forum') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Podcast') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Affiliates') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Invite a Friend') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-sm-4 col-lg-auto mb-3">
                <h5 class="mb-5 text-white">{{ __('ABOUT') }}</h5>
                <ul class="list-unstyled mb-md-4 mb-lg-0">
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('About Us') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Partnerships') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Finance Experts') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Project Management') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Product Manager') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('The Team') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-sm-4 col-lg-auto mb-3">
                <h5 class="mb-5 text-white">{{ __('CONTACT') }}</h5>
                <ul class="list-unstyled mb-md-4 mb-lg-0">
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Contact Us') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Press Center') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('Careers') }}</a></li>
                    <li class="mb-3"><a class="text-light text-decoration-none" href="#!">{{ __('FAQ') }}</a></li>
                </ul>
            </div>
        </div>
        
        <div class="row flex-center">
            <div class="col-auto my-4">
                <ul class="list-unstyled list-inline">
                    <li class="list-inline-item me-3"><a href="#!">
                        <svg class="bi bi-twitter" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#1F3A63" viewBox="0 0 16 16">
                            <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"></path>
                        </svg></a></li>
                    <li class="list-inline-item me-3"><a class="text-decoration-none" href="#!">
                        <svg class="bi bi-facebook" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#1F3A63" viewBox="0 0 16 16">
                            <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"></path>
                        </svg></a></li>
                    <li class="list-inline-item me-3"><a href="#!">
                        <svg class="bi bi-instagram" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#1F3A63" viewBox="0 0 16 16">
                            <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"></path>
                        </svg></a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
@if(session('success')) 
<script> 
Swal.fire({ icon: 'success', title: 'Selamat!', text: '{{ session('success') }}' }); 
</script> 
@endif

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var carousel = new bootstrap.Carousel(document.getElementById('carouselTestimonials'), {
            interval: 5000,
            wrap: true
        });
    });
</script>
@endsection

<!-- ===============================================-->
<!--    JavaScripts-->
<!-- ===============================================-->
<script src="{{ asset('vendors/@popperjs/popper.min.js') }}"></script>
<script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
<script src="{{ asset('vendors/is/is.min.js') }}"></script>
<script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
<script src="{{ asset('assets/js/theme.js') }}"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400&amp;display=swap" rel="stylesheet">

@endsection
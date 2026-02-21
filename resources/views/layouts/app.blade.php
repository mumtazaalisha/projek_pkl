<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'joBest') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

<style>
    html {
    scroll-behavior: smooth;
}

/* Spacing menu desktop */
.navbar-nav .nav-item{
    margin-right:20px;
}
.navbar-nav .nav-item:last-child{
    margin-right:0;
}

/* Tombol Auth */
.btn-login,
.btn-register{
    padding:9px 25px !important;
    font-size:18px;
    border-radius:50px;
}

/* Supaya tombol tidak full lebar */
.navbar-nav .btn-login,
.navbar-nav .btn-register{
    display:inline-block !important;
    width:auto !important;
}

/* Jarak antar tombol mobile */
@media (max-width:768px){
    .navbar-nav .btn-login{
        margin-bottom:12px !important;
    }
}

/* Efek button */
.navbar .btn{
    transition:0.25s;
    color:white !important;
}

.navbar .btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

/* Link hover */
.navbar-nav .nav-link{
    transition:0.25s;
}
.navbar-nav .nav-link:hover{
    transform:translateY(-2px);
    text-shadow: 0 0 15px rgb(0, 208, 255);
    transform: scale(1.05);
}

/* Warna custom */
.custom-nav-link {
    color: #ffffff !important;
    background-color: #1f3a63 !important;
}
.custom-nav-link:hover {
    background-color: #1f3a63 !important;
}

.logo-jobest {
    font-weight: 900;
    font-size: 26px;
    letter-spacing: 1px;
    background: linear-gradient(90deg, #00C6FF, #0072FF);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    transition: 0.4s ease;
}

.logo-jobest:hover {
    text-shadow: 0 0 15px rgba(143, 231, 255, 0.9);
    transform: scale(1.05);
}

</style>


    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand logo-jobest" href="{{ url('/') }}">
    {{ config('app.name', 'joBest') }}
</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest

    <li class="nav-item">
<a class="nav-link" href="{{ url('/#about-us') }}">About Us</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ url('/#jobs') }}">Jobs</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ url('/#career-tips') }}">Career Tips</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ url('/#testimonials') }}">Testimonials</a>
</li>



                            @if (Route::has('login'))
    <li class="nav-item">
        <a class="nav-link btn btn-lg btn-primary rounded-pill bg-gradient btn-login custom-nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
    </li>
@endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-lg btn-primary rounded-pill bg-gradient btn-register custom-nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                {{-- LOGOUT --}}
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>

{{-- DASHBOARD (AUTO ROLE) --}}
<a class="dropdown-item"
   href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('home') }}"
   onclick="event.preventDefault();
            document.getElementById('dashboard-form').submit();">
    {{ __('Dashboard') }}
</a>

<form id="dashboard-form"
      action="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('home') }}"
      method="GET"
      class="d-none">
</form>


                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>

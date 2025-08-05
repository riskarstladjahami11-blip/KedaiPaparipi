<!DOCTYPE html>
<html lang="id">

<head>
    <title>Kedai Paparipi</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('nimad/vendors/images/icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('nimad/vendors/images/icon.png') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Great+Vibes&display=swap" rel="stylesheet">

    {{-- Font Awesome untuk semua icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="{{ asset('css/page/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/jquery.timepicker.css') }}">

    {{-- Main Style --}}
    <link rel="stylesheet" href="{{ asset('css/page/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/paparipi-reservation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page/scroll-buttons.css') }}">

    @yield('extra-css')
</head>

<body>
    <div class="py-1 bg-black top">
        <div class="container">
            <div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span
                                    class="icon-phone2"></span>
                            </div>
                            <span class="text">+62 812345678</span>
                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span
                                    class="icon-paper-plane"></span></div>
                            <span class="text">paparipi@email.com</span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right justify-content-end">
                            <p class="mb-0 register-link"><span>Jam Buka:</span> <span>Senin - Minggu</span>
                                <span>9:00WIT -
                                    23:00 WIT</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Kedai Paparipi</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                        <a href="{{ route('about') }}" class="nav-link">About</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('menu') ? 'active' : '' }}">
                        <a href="{{ route('menu') }}" class="nav-link">Menu</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                    </li>
                    <li class="nav-item cta {{ request()->routeIs('reservation') ? 'active' : '' }}">
                        <a href="{{ route('reservation') }}" class="nav-link" style="color: white">Book a table</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- END nav -->

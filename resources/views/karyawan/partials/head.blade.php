<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Beranda') - Peminjaman Inventaris</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('template-karyawan/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template-karyawan/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('template-karyawan/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('template-karyawan/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template-karyawan/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('template-karyawan/assets/css/main.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Nov 20 2026 with Bootstrap v5.3.9
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

  <!-- Warna tombol Bootstrap disamakan dengan warna tema -->
  <style>
    .btn-primary {
      --bs-btn-bg: var(--accent-color);
      --bs-btn-border-color: var(--accent-color);
      --bs-btn-hover-bg: #92400e;
      --bs-btn-hover-border-color: #92400e;
      --bs-btn-active-bg: #92400e;
      --bs-btn-active-border-color: #92400e;
    }

    .btn-outline-primary {
      --bs-btn-color: var(--accent-color);
      --bs-btn-border-color: var(--accent-color);
      --bs-btn-hover-bg: var(--accent-color);
      --bs-btn-hover-border-color: var(--accent-color);
      --bs-btn-active-bg: var(--accent-color);
      --bs-btn-active-border-color: var(--accent-color);
    }

    /* Sembunyikan scrollbar di kanan halaman (halaman tetap bisa di-scroll) */
    html {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
      display: none;
    }
  </style>
</head>

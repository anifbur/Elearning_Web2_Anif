<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Imsakiyah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
        }

        main {
            flex: 1;
        }

        /* Navbar elegan */
        .navbar-custom {
            background: rgba(25, 135, 84, 0.9);
            backdrop-filter: blur(10px);
        }

        /* Footer elegan */
        .footer-custom {
            background: #1e1e2f;
        }

        /* Carousel styling */
        .carousel-caption {
            background: rgba(0,0,0,0.4);
            padding: 10px;
            border-radius: 10px;
        }

        .carousel-caption h3 {
            font-weight: bold;
        }

        .img-carousel {
            height: 350px;
            object-fit: cover;
        }

        .carousel-inner {
            border-radius: 15px;
            overflow: hidden;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Content --}}
    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
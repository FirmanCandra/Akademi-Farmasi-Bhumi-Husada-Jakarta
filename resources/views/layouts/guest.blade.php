<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- CSS publik milikmu --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    {{-- JS (Bootstrap, axios, Alpine) tetap via Vite --}}
    @vite(['resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f7f9fc;
        }
    </style>
</head>

<body class="bg-body-tertiary" style="font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;">
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-5">
        {{-- Lebarkan sampai ~1100px agar muat 2 kolom --}}
        <div class="container px-3" style="max-width: 1100px;">
            {{ $slot }}
        </div>
    </div>
</body>


</html>
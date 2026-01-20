<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css') @vite('resources/js/app.js')
    <title>Dashboard -
        HarvestHub
    </title>
</head>

<body class="h-full ">
    @include('sweetalert::alert')


    <div class="min-h-full">
        {{-- bawah navbar --}}
        {{-- <x-navbar /> --}}
        <x-navbar></x-navbar>

        {{-- faris header --}}
        <x-header>{{ $title }}</x-header>

        {{-- konten --}}
        <main class="bg-white min-h-screen">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 text-primary-green">
                {{ $slot }}
                <!-- Your content -->
            </div>
        </main>
    </div>



</body>

</html>

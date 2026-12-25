{{-- resources/views/components/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Kasir Kondektur' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50">

    <div class="min-h-screen">
        {{-- nanti bisa ditambah navbar/sidebar di sini --}}
        {{--
            <nav class="flex gap-4 mb-6 border-b pb-3">
            <a href="{{ route('organisasi') }}" class="text-blue-600">Master Office</a>
            <a href="{{ route('operasional') }}" class="text-blue-600">Master Operasional</a>
        </nav>--}}
        <main class="p-6">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
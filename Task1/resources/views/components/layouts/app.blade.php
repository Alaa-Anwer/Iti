<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Posts' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    @if (session('success'))
        <x-ui.alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-ui.alert type="error" :message="session('error')" />
    @endif

    {{ $slot }}
    </div>
</div>
</body>
</html>

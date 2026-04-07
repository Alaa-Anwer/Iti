<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <main class="mx-auto flex min-h-screen max-w-3xl items-center justify-center px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <h1 class="text-2xl font-semibold">Welcome to {{ config('app.name', 'Laravel') }}</h1>
            <p class="mt-2 text-sm text-slate-600">Please sign in to manage orders.</p>
            <div class="mt-6 flex items-center justify-center gap-3">
                @auth
                    <a href="{{ route('orders.index') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white">Go to Orders</a>
                    <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Browse Products</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white">Login</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Register</a>
                    <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Browse Products</a>
                @endauth
            </div>
        </div>
    </main>
</body>
</html>

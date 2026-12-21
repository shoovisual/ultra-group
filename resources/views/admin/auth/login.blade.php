<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <title>Admin sign in Ultra Solutions</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        {{-- favicon --}}
        <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#141414] text-ink antialiased">
        <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
            <div class="flex justify-center mx-auto">
                <img src="{{ asset('images/main-logo-white.svg') }}" alt="Ultra Solutions" class="w-50">
            </div>
            <form method="post" action="{{ route('admin.login.store') }}" class="mt-10 bg-white p-8">
                @csrf
                <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">Admin panel</p>
                <h1 class="mt-2 text-2xl font-bold tracking-[-0.03em]">Sign in</h1>

                @error('email')
                    <p class="mt-4 border-l-2 border-[#e23d2b] bg-[#fff5f3] px-3 py-2 text-sm text-[#b42318]">{{ $message }}</p>
                @enderror

                <label class="mt-6 block text-sm font-medium">Email
                    <input name="email" type="email" required autofocus autocomplete="username" value="{{ old('email') }}" class="mt-1.5 h-11 w-full border border-[#e4e2dc] px-3 text-sm outline-none focus:border-ink">
                </label>
                <label class="mt-4 block text-sm font-medium">Password
                    <input name="password" type="password" required autocomplete="current-password" class="mt-1.5 h-11 w-full border border-[#e4e2dc] px-3 text-sm outline-none focus:border-ink">
                </label>
                <label class="mt-4 flex items-center gap-2 text-sm text-[#3d3d3d]">
                    <input type="checkbox" name="remember" class="h-4 w-4 accent-primary">
                    Keep me signed in
                </label>
                <button type="submit" class="mt-6 inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    Sign in
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </form>
        </main>
    </body>
</html>

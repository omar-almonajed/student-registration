<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التسجيل الطلابي</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<nav class="border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
        <a href="{{ route('courses.index') }}" class="flex items-center gap-3 text-lg font-semibold tracking-tight text-slate-900">
            <x-custom-brand-logo class="h-9 w-9 text-indigo-600" />
            <span>منصة التسجيل الطلابي</span>
        </a>
        <div class="flex items-center gap-3 md:gap-5">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">الكورسات</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">لوحة الإدارة</a>
                @endif
                <a href="{{ route('enrollments.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">اشتراكاتي</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">تسجيل الخروج</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">تسجيل الدخول</a>
            @endauth
        </div>
    </div>
</nav>

<main class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3 text-yellow-900 shadow-sm">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-none" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v4a1 1 0 001 1h1a1 1 0 100-2h-1V7z" clip-rule="evenodd" />
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>

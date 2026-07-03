<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>منصة التسجيل الطلابي</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.35),_transparent_35%),linear-gradient(135deg,_#0f172a_0%,_#111827_100%)] px-4 py-10">
        <div class="w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/10 bg-white/10 shadow-2xl backdrop-blur-xl">
            <div class="grid min-h-[650px] lg:grid-cols-[1.1fr_0.9fr]">
                <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-500 p-10 text-white">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-100">منصة تعليمية متكاملة</p>
                        <h1 class="mt-4 text-4xl font-semibold leading-tight">ابدأ رحلتك التعليمية بثقة وراحة.</h1>
                        <p class="mt-4 max-w-md text-sm leading-7 text-indigo-100/90">منصة حديثة لمتابعة الكورسات والتسجيل السريع والوصول إلى كل ما تحتاجه في مكان واحد.</p>
                    </div>
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 text-sm text-indigo-50">
                        تجربة تعليمية واضحة، جذابة، ومصممة خصيصًا للطلاب اليوم.
                    </div>
                </div>
                <div class="flex items-center justify-center bg-white/95 px-6 py-8 sm:px-10 lg:px-10">
                    <div class="w-full max-w-md">
                        <div class="mb-8 flex items-center justify-center">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 shadow-sm">
                                <x-custom-brand-logo class="h-8 w-8 text-indigo-600" />
                                <span>منصة التسجيل الطلابي</span>
                            </a>
                        </div>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>منصة التسجيل الطلابي</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-900">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.28),_transparent_32%),linear-gradient(135deg,_#0f172a_0%,_#111827_100%)] px-4 py-8 text-black sm:px-6 lg:px-8">
        <header class="mx-auto flex max-w-7xl items-center justify-between rounded-full border border-white/10 bg-white/10 px-5 py-3 backdrop-blur-xl">
            <div class="flex items-center gap-3 text-lg font-bold tracking-tight">
                <x-application-logo class="h-8 w-8 text-indigo-200" />
                <span class="text-black">منصة التسجيل الطلابي</span>
            </div>
            <nav class="flex items-center gap-3 text-sm">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-2 font-medium text-black transition hover:bg-white/20">لوحة التحكم</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-2 font-medium text-black transition hover:bg-white/20">تسجيل الدخول</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-full bg-white px-4 py-2 font-bold text-slate-900 transition hover:bg-slate-100">إنشاء حساب</a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <main class="mx-auto mt-10 grid max-w-7xl items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
            <section class="max-w-2xl">
                <div class="mb-5 inline-flex items-center rounded-full border border-indigo-400/30 bg-indigo-500/10 px-3 py-1 text-sm font-bold text-black shadow-lg">منصة تعليمية حديثة</div>
                <h1 class="text-4xl font-bold tracking-tight text-black shadow-lg sm:text-5xl">إدارة كورساتك واشتراكاتك بسهولة واحترافية</h1>
                <p class="mt-5 text-lg leading-8 font-semibold text-slate-900">منصة بسيطة ومريحة تساعدك على استكشاف الكورسات والتسجيل فيها ومتابعة تعلمك خطوة بخطوة.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 font-bold text-slate-900 transition hover:bg-slate-100">إنشاء حساب</a>
                    <a href="{{ route('courses.index') }}" class="rounded-full border border-black/30 bg-white/20 px-6 py-3 font-bold text-black transition hover:bg-white/30 shadow-lg">استعراض الكورسات</a>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-bold text-black shadow-md">4+</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">كورسات متاحة</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-bold text-black shadow-md">24/7</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">وصول سريع</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-2xl font-semibold text-white">100%</p>
                        <p class="mt-1 text-sm text-slate-300">تجربة مريحة</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                <div class="rounded-[1.5rem] border border-white/10 bg-slate-950/70 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-400">متاحة الآن</p>
                            <h2 class="mt-1 text-xl font-semibold text-white">أبرز الكورسات</h2>
                        </div>
                        <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-sm font-medium text-emerald-300">مباشر</span>
                    </div>
                    <div class="mt-6 space-y-4">
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-white">برمجة تطبيقات الويب</h3>
                                    <p class="text-sm text-slate-300">تعلّم بناء حلول رقمية حديثة</p>
                                </div>
                                <span class="text-sm font-medium text-indigo-300">3 وحدة</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-white">علوم البيانات</h3>
                                    <p class="text-sm text-slate-300">افهم البيانات واتخذ قرارات أكثر ذكاءً</p>
                                </div>
                                <span class="text-sm font-medium text-indigo-300">4 وحدة</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-white">تصميم واجهات المستخدم</h3>
                                    <p class="text-sm text-slate-300">اصنع تجارب رقمية جميلة وسهلة الاستخدام</p>
                                </div>
                                <span class="text-sm font-medium text-indigo-300">2 وحدة</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>

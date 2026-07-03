<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-slate-900">مرحبًا بعودتك</h2>
        <p class="mt-2 text-sm text-slate-600">سجل دخولك للاستمرار في رحلتك التعليمية.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-text-input id="password" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2">تذكرني</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-indigo-600 transition hover:text-indigo-700" href="{{ route('password.request') }}">هل نسيت كلمة المرور؟</a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
            {{ __('تسجيل الدخول') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-slate-600">
        جديد هنا؟
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700">إنشاء حساب</a>
    </div>
</x-guest-layout>

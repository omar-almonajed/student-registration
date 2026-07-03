<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-slate-900">أنشئ حسابك</h2>
        <p class="mt-2 text-sm text-slate-600">ابدأ رحلتك مع تجربة تسجيل سهلة ومريحة.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('الاسم')" />
            <x-text-input id="name" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-text-input id="password" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-indigo-500 focus:bg-white" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
            {{ __('إنشاء الحساب') }}
        </x-primary-button>
    </form>

    <div class="mt-6 text-center text-sm text-slate-600">
        لديك حساب بالفعل؟
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700">تسجيل الدخول</a>
    </div>
</x-guest-layout>

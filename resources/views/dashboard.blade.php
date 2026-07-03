<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-sm font-semibold text-indigo-600">مرحبًا بك</p>
                    <h1 class="mt-1 text-2xl font-semibold text-slate-900">لوحة المستخدم الخاصة بك جاهزة</h1>
                    <p class="mt-2 text-sm text-slate-600">تابع تقدمك، شاهد الكورسات المتاحة، وابدأ رحلتك التعليمية من مكان واحد.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('courses.index') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">استعرض الكورسات</a>
                    <a href="{{ route('enrollments.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">اشتراكاتي</a>
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">الكورسات المتاحة</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">4+</p>
            </div>
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">اشتراكاتك</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">مباشر</p>
            </div>
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">الوصول السريع</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">24/7</p>
            </div>
        </div>
    </div>
</x-app-layout>

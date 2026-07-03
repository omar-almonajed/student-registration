@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="overflow-hidden rounded-[2rem] bg-gradient-to-r from-indigo-700 via-violet-700 to-fuchsia-600 p-8 text-black shadow-xl">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex rounded-full border border-black/30 bg-white/25 px-3 py-1 text-sm font-bold text-black shadow-md">منصة تعليمية حديثة</span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-black shadow-lg sm:text-4xl">استكشف الكورسات المتاحة وابدأ رحلتك التعليمية</h1>
                <p class="mt-3 text-base leading-8 font-semibold text-slate-900 sm:text-lg">اختر من بين كورسات مختارة بعناية لتطوير مهاراتك بطريقة عملية وممتعة.</p>
            </div>
            <a href="{{ route('start-learning') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-lg transition hover:bg-slate-100">ابدأ التعلم الآن</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</div>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($courses as $course)
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-indigo-600">{{ $course->code }}</p>
                        <h2 class="mt-1 text-xl font-semibold text-slate-900">{{ $course->title }}</h2>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">{{ $course->credits }} وحدة</span>
                </div>
                <p class="mt-4 text-sm leading-7 text-slate-600">{{ $course->description ?: 'مادة تعليمية منظمة تساعدك على اكتساب مهارات عملية ومفيدة في مجال العمل والتطوير.' }}</p>
                <div class="mt-5 flex items-center justify-between text-sm text-slate-500">
                    <span>السعة: {{ $course->capacity }}</span>
                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-indigo-600 hover:text-indigo-700">عرض التفاصيل</a>
                </div>
                @auth
                    @if(auth()->user()->role === 'student')
                        <form action="{{ route('enrollments.store') }}" method="POST" class="mt-5">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <button type="submit" class="w-full rounded-full bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">التسجيل الآن</button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <div class="col-span-full rounded-[1.5rem] border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">لا توجد كورسات متاحة حاليًا.</div>
        @endforelse
    </div>

    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">{{ $course->code }}</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $course->title }}</h1>
                <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-600">
                    {{ $course->description ?: 'هذا المساق مصمم لتزويدك بالمهارات الأساسية اللازمة للتقدم بثقة في هذا المجال مع تطبيقات عملية ومحتوى واضح.' }}
                </p>
            </div>
            <div class="rounded-[1.25rem] bg-slate-50 p-4 text-sm text-slate-600">
                <p><span class="font-semibold text-slate-900">الوحدات:</span> {{ $course->credits }}</p>
                <p class="mt-2"><span class="font-semibold text-slate-900">السعة:</span> {{ $course->capacity }}</p>
                <p class="mt-2"><span class="font-semibold text-slate-900">الطلاب المسجلون:</span> {{ $course->enrollments->count() }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-slate-900">ماذا ستتعلم؟</h2>
        <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
            <li>• أساسيات الموضوع بطريقة مبسطة وفعالة.</li>
            <li>• تطبيقات عملية تساعدك على فهم المحتوى بشكل أعمق.</li>
            <li>• رحلة تعلم منظمة مع فرص للتقدم والتقييم.</li>
        </ul>

        @auth
            @if(auth()->user()->role === 'student')
                <form method="POST" action="{{ route('enrollments.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <button type="submit" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">التسجيل في هذا المساق</button>
                </form>
            @endif
        @endauth
    </div>
</div>
@endsection

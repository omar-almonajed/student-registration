@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">لوحة التعلم الشخصية</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">اشتراكاتك الحالية</h1>
                <p class="mt-2 text-sm text-slate-600">تابع كورساتك النشطة وابقَ على اطلاع دائم بما سجلته في رحلتك التعليمية.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">استعرض الكورسات</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</div>
    @endif

    <div class="overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">المادة</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">تاريخ التسجيل</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">الإجراء</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($enrollments as $enrollment)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $enrollment->course->title }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            @if($enrollment->status === 'enrolled')
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700">مسجل</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">{{ $enrollment->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $enrollment->enrolled_at?->format('Y-m-d') ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($enrollment->status === 'enrolled')
                                <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-rose-200 px-3 py-1.5 font-medium text-rose-600 transition hover:bg-rose-50">إلغاء التسجيل</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">لا توجد اشتراكات مسجلة حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        {{ $enrollments->links() }}
    </div>
</div>
@endsection

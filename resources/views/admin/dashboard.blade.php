@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">لوحة الإدارة</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">نظرة عامة على المنصة</h1>
                <p class="mt-2 text-sm text-slate-600">راجع الإحصاءات الأساسية وإدارة العمليات اليومية بكل وضوح.</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">عدد المستخدمين</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['users'] }}</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">عدد الكورسات</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['courses'] }}</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">عدد الاشتراكات</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['enrollments'] }}</p>
        </div>
    </div>

    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">أدوات الإدارة</h2>
        <div class="mt-4 grid gap-3 md:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">إدارة المستخدمين والتأكد من دخولهم إلى المنصة بشكل سليم.</div>
            <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">متابعة الكورسات والاشتراكات التي يتم تسجيلها يوميًا.</div>
        </div>
    </div>
</div>
@endsection

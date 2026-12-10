@extends('layouts.app')

@section('title', 'صيانة العهدة')

@section('content')
<div class="maint-page" dir="rtl">
    <a class="maint-back" href="{{ route('employee.dashboard') }}"><i class="fas fa-arrow-right"></i> الرئيسية</a>
    <h1>صيانة العهدة</h1>
    <p class="maint-lead">اختر السيارة أو الجهاز المسند إليك، ثم اكتب المشكلة. يصل الطلب إلى مسؤول مشروعك ويبقى ظاهراً لديه حتى تسجيل النتيجة. شرائح الاتصال غير مشمولة هنا.</p>

    @if(session('success'))
        <div class="maint-ok">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="maint-err">{{ $errors->first() }}</div>
    @endif

    @if(empty($requestsReady))
        <div class="maint-err">جدول طلبات الصيانة غير موجود في قاعدة البوابة. التحديث السابق أنشأ الجدول في قاعدة HRMS فقط. يرجى تنفيذ php artisan migrate من مجلد البوابة.</div>
    @endif

    @if($items === [])
        <div class="maint-empty">لا توجد سيارة أو جهاز مسجّل باسمك حالياً.</div>
    @else
        <form method="POST" action="{{ route('employee.maintenance.store') }}" class="maint-card">
            @csrf
            <label>العهدة</label>
            <select name="asset" required>
                <option value="">اختر من العهد المسندة إليك</option>
                @foreach($items as $item)
                    <option value="{{ $item['key'] }}" @selected(old('asset') === $item['key']) @disabled(in_array($item['key'], $openKeys, true))>
                        {{ $item['kind'] }} — {{ $item['label'] }}{{ in_array($item['key'], $openKeys, true) ? ' (طلب مفتوح)' : '' }}
                    </option>
                @endforeach
            </select>
            <label>المشكلة</label>
            <textarea name="problem" rows="4" maxlength="1000" required placeholder="مثال: ارتفاع حرارة السيارة، أو انطفاء شاشة الحاسوب">{{ old('problem') }}</textarea>
            <button type="submit">إرسال طلب الصيانة</button>
        </form>
    @endif

    @if($mine->isNotEmpty())
        <h2>طلباتك</h2>
        @foreach($mine as $row)
            <article class="maint-card {{ $row->status === 'open' ? 'is-open' : 'is-done' }}">
                <div class="maint-row">
                    <strong>{{ $row->status === 'open' ? 'قيد المتابعة' : 'مغلق' }}</strong>
                    <time>{{ \Carbon\Carbon::parse($row->created_at)->diffForHumans() }}</time>
                </div>
                <p>{{ $row->problem }}</p>
                @if($row->result)
                    <div class="maint-result">النتيجة: {{ $row->result }}</div>
                @endif
            </article>
        @endforeach
    @endif
</div>
<style>
.maint-page { max-width: 520px; margin: 0 auto; padding: 18px 16px 96px; color: #0f172a; }
.maint-back { color: #6366f1; text-decoration: none; font-weight: 700; }
.maint-page h1 { font-size: 1.4rem; margin: 10px 0 6px; }
.maint-lead, .maint-page h2 { font-size: .92rem; }
.maint-lead { color: #475569; }
.maint-card { background: #fff; border-radius: 16px; padding: 14px; margin-top: 12px; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
.maint-card label { display: block; font-weight: 700; margin: 8px 0 4px; }
.maint-card select, .maint-card textarea { width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px; }
.maint-card button { margin-top: 10px; width: 100%; border: 0; border-radius: 12px; padding: 12px; background: #0f766e; color: #fff; font-weight: 700; }
.maint-ok, .maint-err, .maint-empty { border-radius: 12px; padding: 10px 12px; margin-top: 12px; }
.maint-ok { background: #ecfdf5; color: #047857; }
.maint-err { background: #fef2f2; color: #b91c1c; }
.maint-empty { background: #f8fafc; color: #64748b; }
.maint-row { display: flex; justify-content: space-between; gap: 8px; }
.is-open { border-right: 4px solid #ef6c00; }
.is-done { border-right: 4px solid #0f766e; }
.maint-result { margin-top: 8px; background: #f0fdf4; border-radius: 10px; padding: 8px; }
</style>
@endsection

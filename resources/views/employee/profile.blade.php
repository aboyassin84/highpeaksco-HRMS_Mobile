{{-- resources/views/employee/profile.blade.php --}}
@extends('layouts.app')

@section('title', 'ملفي الشخصي')

@section('content')

<style>

/* =========================================
   ROOT
========================================= */
:root{
    --primary:#6366f1;
    --primary2:#8b5cf6;
    --success:#10b981;
    --warning:#f59e0b;
    --danger:#ef4444;

    --bg:#f4f7fb;
    --card:#ffffff;

    --text:#0f172a;
    --muted:#64748b;

    --border:#eef2f7;
}

/* =========================================
   BODY
========================================= */
body{
    background:
        linear-gradient(
            180deg,
            #eef2ff 0%,
            #f8fafc 100%
        );

    font-family:'Tajawal',sans-serif;

    overflow-x:hidden;
}

/* =========================================
   CONTAINER
========================================= */
.profile-container{
    max-width:950px;
    margin:auto;

    padding:14px 14px 120px;
}

/* =========================================
   HERO
========================================= */
.profile-hero{

    position:relative;

    overflow:hidden;

    border-radius:34px;

    padding:26px 22px;

    margin-bottom:18px;

    background:
        radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
        linear-gradient(
            135deg,
            #0b1220 0%,
            #1e293b 58%,
            #0f172a 100%
        );

    color:white;

    box-shadow:
        0 20px 45px rgba(99,102,241,0.22);

    animation:heroShow .7s ease;
}

/* Glow */
.profile-hero::before{
    content:'';

    position:absolute;

    width:240px;
    height:240px;

    border-radius:50%;

    background:rgba(255,255,255,.12);

    top:-90px;
    left:-70px;
}

/* Animation */
@keyframes heroShow{
    from{
        opacity:0;
        transform:translateY(35px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* =========================================
   HERO CONTENT
========================================= */
.hero-content{
    position:relative;
    z-index:2;

    display:flex;
    align-items:center;
    gap:18px;
}

/* =========================================
   AVATAR
========================================= */
.profile-avatar,
.avatar-placeholder{

    width:95px;
    height:95px;

    border-radius:50%;

    flex-shrink:0;

    border:4px solid rgba(255,255,255,.3);

    box-shadow:
        0 10px 25px rgba(0,0,0,.15);

    animation:floatAvatar 3s ease-in-out infinite;
}

.profile-avatar{
    object-fit:cover;
}

.avatar-placeholder{
    background:rgba(255,255,255,.15);

    display:flex;
    align-items:center;
    justify-content:center;

    backdrop-filter:blur(10px);
}

.avatar-placeholder i{
    font-size:38px;
    color:white;
}

/* Float */
@keyframes floatAvatar{
    0%,100%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-5px);
    }
}

/* =========================================
   HERO INFO
========================================= */
.hero-info h2{
    font-size:1.55rem;
    font-weight:800;
    margin-bottom:6px;
}

.hero-job{
    font-size:.95rem;
    opacity:.9;

    margin-bottom:12px;
}

/* Tags */
.hero-tags{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}

.hero-tag{
    background:rgba(255,255,255,.15);

    border:1px solid rgba(255,255,255,.15);

    padding:8px 14px;

    border-radius:50px;

    font-size:.75rem;
    font-weight:700;

    backdrop-filter:blur(10px);
}

/* =========================================
   QUICK GRID
========================================= */
.quick-grid{
    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:14px;

    margin-bottom:18px;
}

/* =========================================
   QUICK CARD
========================================= */
.quick-card{

    background:rgba(255,255,255,.92);

    border-radius:24px;

    padding:18px;

    position:relative;

    overflow:hidden;

    box-shadow:
        0 10px 25px rgba(0,0,0,.05);

    transition:.35s;

    animation:cardFade .6s ease;
}

.quick-card:hover{
    transform:translateY(-4px);
}

/* Animation */
@keyframes cardFade{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Icon */
.quick-icon{

    width:48px;
    height:48px;

    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:18px;

    margin-bottom:14px;
}

.bg-blue{
    background:linear-gradient(135deg,#6366f1,#4f46e5);
}

.bg-green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.bg-orange{
    background:linear-gradient(135deg,#f59e0b,#ea580c);
}

.bg-pink{
    background:linear-gradient(135deg,#ec4899,#db2777);
}

/* Text */
.quick-title{
    color:var(--muted);
    font-size:.72rem;
    margin-bottom:6px;
}

.quick-value{
    color:var(--text);

    font-size:.95rem;
    font-weight:800;

    word-break:break-word;
}

/* =========================================
   SECTION CARD
========================================= */
.section-card{

    background:white;

    border-radius:28px;

    padding:20px;

    margin-bottom:18px;

    box-shadow:
        0 8px 24px rgba(0,0,0,.05);

    border:1px solid #f1f5f9;
}

/* =========================================
   SECTION HEADER
========================================= */
.section-header{
    display:flex;
    align-items:center;
    gap:12px;

    margin-bottom:18px;
}

/* Icon */
.section-icon{

    width:46px;
    height:46px;

    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:18px;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #8b5cf6
        );

    box-shadow:
        0 8px 18px rgba(99,102,241,.25);
}

/* Title */
.section-header h3{
    margin:0;

    font-size:1rem;
    font-weight:800;

    color:var(--text);
}

/* =========================================
   INFO GRID
========================================= */
.info-grid{
    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:14px;
}

/* Item */
.info-item{

    background:#f8fafc;

    border-radius:18px;

    padding:14px;

    transition:.3s;
}

.info-item:hover{
    background:#eef2ff;

    transform:translateY(-3px);
}

/* Label */
.info-label{
    display:flex;
    align-items:center;
    gap:6px;

    font-size:.72rem;
    color:var(--muted);

    margin-bottom:6px;
}

/* Value */
.info-value{
    color:var(--text);

    font-size:.92rem;
    font-weight:700;

    line-height:1.7;

    word-break:break-word;
}

/* =========================================
   COLLAPSE
========================================= */
.collapse-btn{

    width:100%;

    border:none;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #8b5cf6
        );

    color:white;

    padding:16px 18px;

    border-radius:22px;

    display:flex;
    align-items:center;
    justify-content:space-between;

    font-weight:800;

    transition:.3s;

    box-shadow:
        0 10px 24px rgba(99,102,241,.2);
}

.collapse-btn:hover{
    transform:translateY(-2px);
}

/* Arrow */
.collapse-arrow{
    transition:.4s;
}

.collapse-btn.active .collapse-arrow{
    transform:rotate(180deg) scale(1.1);
}

/* Content */
.collapse-content{

    max-height:0;

    overflow:hidden;

    transition:max-height .45s ease;
}

.collapse-content.show{
    max-height:3000px;
}

/* =========================================
   GALLERY
========================================= */
.gallery-grid{
    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:14px;
}

.gallery-item{

    background:#f8fafc;

    border-radius:22px;

    overflow:hidden;

    padding:10px;
}

.gallery-img{

    width:100%;
    height:120px;

    object-fit:cover;

    border-radius:16px;

    transition:.4s;
}

.gallery-img:hover{
    transform:scale(1.04);
}

/* =========================================
   FILE ITEM
========================================= */
.file-item{

    background:#f8fafc;

    border-radius:20px;

    padding:14px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    gap:14px;

    margin-bottom:12px;

    flex-wrap:wrap;
}

.file-name{
    font-weight:700;
    color:var(--text);
}

.file-date{
    font-size:.72rem;
    color:var(--muted);
}

/* =========================================
   BUTTONS
========================================= */
.action-buttons{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:12px;
}

/* Button */
.btn-modern{

    border:none;

    padding:14px;

    border-radius:18px;

    color:white;

    font-weight:700;

    text-decoration:none;

    text-align:center;

    transition:.3s;
}

.btn-modern:hover{
    transform:translateY(-3px);
    color:white;
}



/* =========================================
   MOBILE
========================================= */
@media(max-width:768px){

    .profile-container{
        padding:12px 12px 120px;
    }

    .hero-content{
        flex-direction:column;
        text-align:center;
    }

    .hero-tags{
        justify-content:center;
    }

    .info-grid{
        grid-template-columns:1fr;
    }

    .quick-grid{
        grid-template-columns:1fr 1fr;
    }

    .gallery-grid{
        grid-template-columns:1fr 1fr;
    }

    .action-buttons{
        grid-template-columns:1fr;
    }

    .section-card{
        padding:18px;
        border-radius:24px;
    }

    .profile-hero{
        border-radius:28px;
    }

}

.profile-container{
    max-width:520px !important;
    padding:10px 14px 8px !important;
}
.profile-hero{
    border-radius:22px !important;
    padding:16px 14px !important;
    margin-bottom:12px !important;
}
.profile-avatar,
.avatar-placeholder{
    width:72px !important;
    height:72px !important;
}
.hero-content{ gap:12px !important; }
.quick-grid{ gap:8px !important; }
.quick-card{ padding:12px 10px !important; border-radius:16px !important; }

</style>

<div class="profile-container">

    <!-- HERO -->
    <div class="profile-hero">

        <div class="hero-content">

            <!-- Avatar -->
            @if($employee->photo)

                <img
                    src="{{ route('employee.image.show', ['path' => $employee->photo]) }}"
                    class="profile-avatar"
                    alt="صورة">

            @else

                <div class="avatar-placeholder">
                    <i class="fas fa-user"></i>
                </div>

            @endif

            <!-- Info -->
            <div class="hero-info">

                <h2>{{ $employee->name }}</h2>

                <div class="hero-job">
                    {{ $employee->job_title ?? 'موظف' }}
                </div>

                <div class="hero-tags">

                    <div class="hero-tag">
                        🏢 {{ $employee->department_name ?? '-' }}
                    </div>

                    <div class="hero-tag">
                        🚀 {{ $employee->project_name ?? '-' }}
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- QUICK INFO -->
    <div class="quick-grid">

        <div class="quick-card">
            <div class="quick-icon bg-blue">
                <i class="fas fa-phone"></i>
            </div>

            <div class="quick-title">رقم الجوال</div>

            <div class="quick-value">
                {{ $employee->phone ?? '-' }}
            </div>
        </div>

        <div class="quick-card">
            <div class="quick-icon bg-green">
                <i class="fas fa-envelope"></i>
            </div>

            <div class="quick-title">البريد الإلكتروني</div>

            <div class="quick-value">
                {{ $employee->email ?? '-' }}
            </div>
        </div>

        <div class="quick-card">
            <div class="quick-icon bg-orange">
                <i class="fas fa-wallet"></i>
            </div>

            <div class="quick-title">الراتب</div>

            <div class="quick-value">
                {{ number_format($employee->base_salary,2) }}
                {{ $employee->currency }}
            </div>
        </div>

        <div class="quick-card">
            <div class="quick-icon bg-pink">
                <i class="fas fa-calendar"></i>
            </div>

            <div class="quick-title">تاريخ التعيين</div>

            <div class="quick-value">
                {{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '-' }}
            </div>
        </div>

    </div>

    <!-- PERSONAL -->
    <div class="section-card">

        <div class="section-header">

            <div class="section-icon">
                <i class="fas fa-id-card"></i>
            </div>

            <h3>المعلومات الشخصية</h3>

        </div>

        <div class="info-grid">

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-fingerprint"></i>
                    الرقم الوظيفي
                </div>

                <div class="info-value">
                    {{ $employee->job_number ?? 'EMP-'.$employee->id }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-id-badge"></i>
                    الرقم الوطني
                </div>

                <div class="info-value">
                    {{ $employee->id_number ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-flag"></i>
                    الجنسية
                </div>

                <div class="info-value">
                    {{ $employee->nationality ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-heart"></i>
                    الحالة الاجتماعية
                </div>

                <div class="info-value">

                    @php
                        $status = [
                            'single'=>'أعزب',
                            'married'=>'متزوج',
                            'divorced'=>'مطلق',
                            'widowed'=>'أرمل'
                        ];
                    @endphp

                    {{ $status[$employee->marital_status] ?? '-' }}

                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-birthday-cake"></i>
                    تاريخ الميلاد
                </div>

                <div class="info-value">
                    {{ $employee->birth_date ? \Carbon\Carbon::parse($employee->birth_date)->format('Y-m-d') : '-' }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-map-marker-alt"></i>
                    العنوان
                </div>

                <div class="info-value">
                    {{ $employee->address ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <!-- JOB -->
    <div class="section-card">

        <div class="section-header">

            <div class="section-icon">
                <i class="fas fa-briefcase"></i>
            </div>

            <h3>المعلومات الوظيفية</h3>

        </div>

        <div class="info-grid">

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-plane"></i>
                    الإجازات السنوية
                </div>

                <div class="info-value">
                    {{ $employee->annual_leaves ?? 0 }} يوم
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-user-tie"></i>
                    نوع العمالة
                </div>

                <div class="info-value">
                    {{ $employee->work_status == 'regular' ? 'منتظمة' : 'مؤقتة' }}
                </div>
            </div>

            @if($employee->insured == 'yes')

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-shield-alt"></i>
                    التأمين
                </div>

                <div class="info-value">

                    @if($employee->insurance_type == 'percentage')

                        {{ number_format($employee->insurance_value ?? 5.125,3) }}%

                    @else

                        {{ number_format($employee->insurance_value ?? 0,2) }}
                        {{ $employee->currency }}

                    @endif

                </div>
            </div>

            @endif

            @if($employee->has_contract)

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-file-signature"></i>
                    العقد
                </div>

                <div class="info-value">

                    {{ \Carbon\Carbon::parse($employee->contract_start_date)->format('Y-m-d') }}

                    →

                    {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('Y-m-d') }}

                </div>
            </div>

            @endif

        </div>

    </div>

    <!-- BANK -->
    @if($employee->bank_name || $employee->bank_account_number)

    <div class="section-card">

        <div class="section-header">

            <div class="section-icon">
                <i class="fas fa-university"></i>
            </div>

            <h3>المعلومات البنكية</h3>

        </div>

        <div class="info-grid">

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-building"></i>
                    البنك
                </div>

                <div class="info-value">
                    {{ $employee->bank_name ?? '-' }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">
                    <i class="fas fa-credit-card"></i>
                    رقم الحساب
                </div>

                <div class="info-value">
                    {{ $employee->bank_account_number ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    @endif

    <!-- DOCUMENTS COLLAPSE -->
    <div class="section-card">

        <button class="collapse-btn" onclick="toggleCollapse(this,'docsCollapse')">

            <span>
                📁 المستندات والملفات
            </span>

            <i class="fas fa-chevron-down collapse-arrow"></i>

        </button>

        <div class="collapse-content mt-3" id="docsCollapse">

            <!-- IMAGES -->
            @if($images->isNotEmpty())

            <div class="mb-4">

                <h6 class="fw-bold mb-3">
                    📸 الصور
                </h6>

                <div class="gallery-grid">

                    @foreach($images as $image)

                    <div class="gallery-item">

                        <img
                            src="{{ route('employee.image.show', ['path' => $image->file_path]) }}"
                            class="gallery-img">

                        <div class="mt-2 small fw-bold">
                            {{ $image->file_name }}
                        </div>

                        <div class="d-flex gap-2 mt-2">

                            <a
                                href="{{ route('employee.image.show', ['path' => $image->file_path]) }}"
                                target="_blank"
                                class="btn btn-light btn-sm flex-fill">

                                👁️ عرض

                            </a>

                            <a
                                href="{{ route('employee.image.download', ['path' => $image->file_path]) }}"
                                class="btn btn-primary btn-sm flex-fill">

                                ⬇️ تحميل

                            </a>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

            @endif

            <!-- FILES -->
            @if($files->isNotEmpty())

            <div>

                <h6 class="fw-bold mb-3">
                    📄 الملفات
                </h6>

                @foreach($files as $file)

                <div class="file-item">

                    <div>

                        <div class="file-name">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            {{ $file->file_name }}
                        </div>

                        <div class="file-date">
                            {{ \Carbon\Carbon::parse($file->created_at)->format('Y-m-d') }}
                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <a
                            href="{{ route('employee.image.show', ['path' => $file->file_path]) }}"
                            target="_blank"
                            class="btn btn-light btn-sm">

                            👁️ عرض

                        </a>

                        <a
                            href="{{ route('employee.image.download', ['path' => $file->file_path]) }}"
                            class="btn btn-primary btn-sm">

                            ⬇️ تحميل

                        </a>

                    </div>

                </div>

                @endforeach

            </div>

            @endif

        </div>

    </div>

    <!-- NOTES -->
    @if($employee->notes)

    <div class="section-card">

        <div class="section-header">

            <div class="section-icon">
                <i class="fas fa-pen"></i>
            </div>

            <h3>ملاحظات</h3>

        </div>

        <div class="info-item">

            <div class="info-value" style="line-height:2;">
                {{ $employee->notes }}
            </div>

        </div>

    </div>

    @endif



</div>


<script>

function toggleCollapse(button,id){

    const content=document.getElementById(id);

    button.classList.toggle('active');

    content.classList.toggle('show');
}

</script>

@endsection
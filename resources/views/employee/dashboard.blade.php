{{-- resources/views/employee/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

<style>

/* =========================================
   Background
========================================= */
html:has(.dashboard-wrapper),
body:has(.dashboard-wrapper){
    height: 100%;
    overflow: hidden;
}
body{
    background:
        linear-gradient(
            135deg,
            #6366f1 0%,
            #8b5cf6 50%,
            #a855f7 100%
        );

    min-height: 100svh;
    overflow-x: hidden;
}
body:has(.dashboard-wrapper){
    padding-top: env(safe-area-inset-top) !important;
    padding-bottom: 0 !important;
    height: 100svh;
    overflow: hidden;
}
body:has(.dashboard-wrapper) .portal-wrap{
    padding: 0 !important;
    height: 100%;
}

/* خلفية متحركة */
body::before{
    content:'';
    position:fixed;
    inset:0;

    background:
        radial-gradient(circle at top left, rgba(255,255,255,0.18), transparent 30%),
        radial-gradient(circle at bottom right, rgba(255,255,255,0.12), transparent 25%);

    pointer-events:none;
    animation: bgMove 10s ease-in-out infinite alternate;
}

@keyframes bgMove{
    from{
        transform: translateY(0px);
    }
    to{
        transform: translateY(-20px);
    }
}

/* =========================================
   Wrapper
========================================= */
.dashboard-wrapper{
    height: calc(100svh - env(safe-area-inset-top) - 64px - env(safe-area-inset-bottom));
    min-height: 0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding: 8px 14px;
    overflow-y: auto;
    box-sizing: border-box;
}

/* =========================================
   Dashboard Card
========================================= */
.dashboard-card{

    position:relative;

    width:100%;
    max-width:380px;

    background: rgba(255,255,255,0.92);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border-radius:28px;

    padding:16px 18px 14px;
    max-height: 100%;

    text-align:center;

    border:1px solid rgba(255,255,255,0.35);

    box-shadow:
        0 20px 50px rgba(0,0,0,0.18),
        0 8px 20px rgba(0,0,0,0.08);

    overflow-x:hidden;
    overflow-y:auto;

    animation: cardShow 0.7s ease;
}

/* لمعة */
.dashboard-card::before{
    content:'';

    position:absolute;
    inset:0;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,0.25),
            rgba(255,255,255,0)
        );

    pointer-events:none;
}

/* ظهور */
@keyframes cardShow{
    from{
        opacity:0;
        transform:translateY(50px) scale(0.95);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

/* =========================================
   Welcome Icon
========================================= */
.welcome-icon{
    font-size:32px;
    margin-bottom:8px;
    line-height:1;

    animation: handWave 2s ease-in-out infinite;
}

@keyframes handWave{
    0%,100%{
        transform: rotate(0deg);
    }
    20%{
        transform: rotate(15deg);
    }
    40%{
        transform: rotate(-10deg);
    }
    60%{
        transform: rotate(15deg);
    }
}

/* =========================================
   Profile Image
========================================= */
.profile-wrapper{
    position:relative;
    width:88px;
    height:88px;
    margin:0 auto 10px auto;
}

/* الحلقة */
.profile-wrapper::before{
    content:'';

    position:absolute;
    inset:-5px;

    border-radius:50%;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #8b5cf6,
            #ec4899
        );

    z-index:0;

    animation: rotateBorder 6s linear infinite;
}

/* دوران */
@keyframes rotateBorder{
    from{
        transform:rotate(0deg);
    }
    to{
        transform:rotate(360deg);
    }
}

/* الصورة */
.profile-img{
    position:relative;
    z-index:2;

    width:100%;
    height:100%;

    border-radius:50%;
    object-fit:cover;

    border:4px solid white;

    box-shadow:
        0 10px 25px rgba(0,0,0,0.15);

    animation: imageFloat 3s ease-in-out infinite;
}

/* صورة افتراضية */
.default-avatar{
    position:relative;
    z-index:2;

    width:100%;
    height:100%;

    border-radius:50%;

    background:
        linear-gradient(
            135deg,
            #c7d2fe,
            #8b5cf6
        );

    display:flex;
    align-items:center;
    justify-content:center;

    border:4px solid white;

    box-shadow:
        0 10px 25px rgba(0,0,0,0.15);

    animation: imageFloat 3s ease-in-out infinite;
}

.default-avatar i{
    font-size:42px;
    color:white;
}

/* حركة */
@keyframes imageFloat{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-6px);
    }
}

/* =========================================
   Greeting
========================================= */
.greeting{
    font-size:22px;
    font-weight:800;

    color:#1e293b;

    margin-bottom:2px;

    letter-spacing:-0.5px;
}

.employee-name{
    font-size:18px;
    font-weight:700;

    color:#334155;

    margin-bottom:6px;
}

/* =========================================
   Job Title
========================================= */
.job-title{

    display:inline-flex;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    gap:6px;

    background:#f8fafc;

    color:#64748b;

    font-size:14px;
    font-weight:600;

    padding:6px 12px;

    border-radius:50px;

    margin-bottom:8px;
}

/* =========================================
   Last Visit
========================================= */
.home-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:6px;
    width:100%;
    margin-top:10px;
}
.home-actions a{
    background:#eef2ff;
    color:#4338ca;
    text-decoration:none;
    font-weight:800;
    font-size:12px;
    padding:8px 6px;
    border-radius:12px;
}
.logout-form{ width:100%; margin-top:8px; }
.logout-form button{
    width:100%;
    border:0;
    background:#fee2e2;
    color:#b91c1c;
    font-weight:800;
    padding:8px;
    border-radius:12px;
}

.last-visit{

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #8b5cf6
        );

    color:white;

    display:inline-flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:4px;

    padding:8px 14px;

    border-radius:16px;

    font-size:13px;
    font-weight:600;
    text-align:center;
    line-height:1.55;

    box-shadow:
        0 8px 20px rgba(99,102,241,0.28);

    animation: glowPulse 3s ease-in-out infinite;
}
.last-visit .visit-main{
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.last-visit .visit-exact{
    font-size:11px;
    font-weight:700;
    opacity:.92;
}

.project-name {
    background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
    color: #4338ca;
    margin-top: -10px;
}

.project-name i {
    color: #4338ca;
}

/* Glow */
@keyframes glowPulse{
    0%,100%{
        box-shadow:
            0 8px 20px rgba(99,102,241,0.28);
    }
    50%{
        box-shadow:
            0 12px 28px rgba(139,92,246,0.4);
    }
}

.last-visit i{
    font-size:14px;
}

/* =========================================
   Responsive
========================================= */
@media(max-width:576px){

    .dashboard-card{
        border-radius:24px;
        padding:14px 14px 12px;
    }

    .greeting{
        font-size:20px;
    }

    .employee-name{
        font-size:16px;
    }

    .job-title{
        font-size:13px;
    }

    .last-visit{
        width:100%;
        justify-content:center;
    }
}

</style>

<div class="dashboard-wrapper">

    <div class="dashboard-card">

        <!-- أيقونة ترحيب -->
        <div class="welcome-icon">
            👋
        </div>

        <!-- الصورة -->
        <div class="profile-wrapper">

            @if($employee->photo)

                <img
                    src="{{ route('employee.image.show', ['path' => $employee->photo]) }}"
                    class="profile-img"
                    alt="{{ $employee->name }}"
                >

            @else

                <div class="default-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>

            @endif

        </div>

        <!-- الترحيب -->
        <div class="greeting">
            مرحباً
        </div>

        <!-- الاسم -->
        <div class="employee-name">
            {{ $employee->name }}
        </div>

        <!-- الوظيفة -->
        <div class="job-title">

            {{ $employee->job_title ?? 'موظف' }}

            @if($employee->department_name)
                <span>•</span>
                {{ $employee->department_name }}
            @endif

        </div>
        <!-- المشروع -->
<div class="job-title project-name">

    <i class="fas fa-building me-1"></i>
    {{ $employee->project_name ?? 'بدون مشروع' }}

</div>


        <div class="last-visit">
            <div class="visit-main">
                <i class="fas fa-clock"></i>
                آخر زيارة: {{ $lastVisitDate }}
            </div>
            @if(!empty($lastVisitExact))
                <div class="visit-exact">{{ $lastVisitExact }}</div>
            @endif
        </div>

        <div class="home-actions">
            <a href="{{ route('employee.attendance.index') }}">الحضور</a>
            <a href="{{ route('employee.payrolls.index') }}">الرواتب</a>
            <a href="{{ route('employee.requests.index') }}">طلبات</a>
            <a href="{{ route('employee.inbox.index') }}">إشعارات</a>
            <a href="{{ route('employee.bylaws.index') }}">اللائحة</a>
            <a href="{{ route('employee.maintenance.index') }}">صيانة العهدة</a>
        </div>

        <form method="POST" action="{{ route('employee.logout') }}" class="logout-form">
            @csrf
            <button type="submit">تسجيل الخروج</button>
        </form>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    console.log('🎉 مرحباً {{ $employee->name }}');

    // تأثير خفيف للكارد
    const card = document.querySelector('.dashboard-card');

    card.addEventListener('mousemove', (e) => {

        const rect = card.getBoundingClientRect();

        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateY = ((x - centerX) / centerX) * 4;
        const rotateX = ((centerY - y) / centerY) * 4;

        card.style.transform =
            `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;

    });

    card.addEventListener('mouseleave', () => {

        card.style.transform =
            'rotateX(0deg) rotateY(0deg)';

    });

});

</script>

@endsection
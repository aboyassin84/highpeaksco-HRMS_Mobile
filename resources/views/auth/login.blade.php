<x-guest-layout>
    <!-- عرض حالة الجلسة -->
    <div class=" justify-content-center align-items-center">
        <div class="alert alert-info text-center mb-4" role="alert">
            للتقنيــة الحديثــة (2ME) منظومة
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- حقل البريد الإلكتروني -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- حقل كلمة المرور -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- تذكرني -->
        <div class="form-check mb-3">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <label for="remember_me" class="form-check-label">{{ __('Remember me') }}</label>
        </div>

        <!-- روابط وأزرار -->
        <div class="d-flex justify-content-between align-items-center">
            {{-- @if (Route::has('password.request'))
                <a class="btn btn-link p-0" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif --}}

            <button type="submit" class="btn btn-primary">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>

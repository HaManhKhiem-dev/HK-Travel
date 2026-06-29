@extends('layouts.auth')

@section('title', 'Đăng nhập | HK Travel')

@section('content')
<div class="login-wrapper">

    <div class="login-left">
        <div class="brand-content text-center">
            <img src="{{ asset('images/logo.png') }}?v=3" alt="HK-Travel" class="mb-3" style="height: 100px; width: auto; object-fit: contain; filter: drop-shadow(0 4px 15px rgba(212, 175, 55, 0.3)); animation: floatAnim 3s ease-in-out infinite;">
            <div class="brand-text justify-content-center d-flex align-items-center mb-2">
                <span class="brand-hk" style="font-size: 42px; color: #fff; font-weight: 800; text-shadow: 2px 2px 8px rgba(0,0,0,0.3);">HK</span>
                <span class="brand-travel ms-2" style="font-size: 44px; font-weight: 800; background: linear-gradient(135deg, #d4af37 0%, #00b4d8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 2px 2px 8px rgba(0,0,0,0.2);">Travel</span>
            </div>
            <p class="text-white-50 fs-5 mt-2" style="font-weight: 300; letter-spacing: 0.5px;">Hành trình thượng lưu, Trải nghiệm đẳng cấp</p>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box shadow-lg">
            <h3 class="fw-bold mb-4">Đăng Nhập</h3>

            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 text-center py-2 px-3 mb-4 small" style="background: rgba(220, 53, 69, 0.2); color: #ff6b6b;">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 text-center py-2 px-3 mb-4 small" style="background: rgba(40, 167, 69, 0.2); color: #2ecc71;">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                
                <div class="mb-4 position-relative">
                    <label class="form-label small fw-bold text-white-50 mb-2">ĐỊA CHỈ EMAIL</label>
                    <div class="input-group-luxury">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control-luxury @error('email') is-invalid-luxury @enderror" placeholder="nhapemail@domain.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-2" style="color: #ff6b6b !important;"><i class="fas fa-info-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 position-relative">
                    <label class="form-label small fw-bold text-white-50 mb-2">MẬT KHẨU</label>
                    <div class="input-group-luxury">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-control-luxury @error('password') is-invalid-luxury @enderror" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-2" style="color: #ff6b6b !important;"><i class="fas fa-info-circle me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary-luxury mt-3 py-3 w-100 fw-bold">ĐĂNG NHẬP NGAY</button>
            </form>

            <div class="register-link mt-4 text-center">
                <span class="text-white-50">Chưa có tài khoản?</span>
                <a href="{{ route('register') }}" class="ms-1 fw-bold text-decoration-none" style="color: #d4af37; border-bottom: 1px dashed #d4af37; padding-bottom: 2px;">Đăng ký ngay</a>
            </div>
        </div>
    </div>

</div>
@endsection

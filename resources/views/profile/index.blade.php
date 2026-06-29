@extends('layouts.client')

@section('title', 'Hồ sơ cá nhân | HK Travel')

@section('content')
<div class="container py-5" style="margin-top: 100px; font-family: 'Inter', sans-serif;">
    
    {{-- ALERT NOTIFICATION --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm p-4 mb-4 d-flex align-items-center" style="background: rgba(40, 167, 69, 0.1); color: #2e7d32;">
            <i class="fas fa-check-circle fa-lg me-3"></i>
            <div>
                <h6 class="fw-bold mb-0">Thành công!</h6>
                <span class="small">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('success_password'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm p-4 mb-4 d-flex align-items-center" style="background: rgba(40, 167, 69, 0.1); color: #2e7d32;">
            <i class="fas fa-key fa-lg me-3"></i>
            <div>
                <h6 class="fw-bold mb-0">Thay đổi mật khẩu thành công!</h6>
                <span class="small">{{ session('success_password') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm p-4 mb-4 d-flex align-items-center" style="background: rgba(220, 53, 69, 0.1); color: #c62828;">
            <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
            <div>
                <h6 class="fw-bold mb-0">Có lỗi xảy ra!</h6>
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row g-4">
        
        {{-- BÊN TRÁI: THÔNG TIN TỔNG QUAN --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-white mb-4">
                <div class="card-body">
                    {{-- AVATAR UPLOAD CONTAINER --}}
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        @method('PUT')
                        <!-- Giữ lại các input khác khi submit ảnh -->
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        
                        <div class="position-relative d-inline-block mb-3">
                            <div class="avatar-container rounded-circle border border-4 border-light shadow" style="width: 150px; height: 150px; overflow: hidden; background: var(--primary); margin: 0 auto;">
                                @if ($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="avatar" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white fw-bold fs-1">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <label for="avatarInput" class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; cursor: pointer; transition: all 0.3s; border: 2px solid #fff;">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*" onchange="document.getElementById('avatarForm').submit();">
                        </div>
                    </form>

                    <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                    
                    {{-- ROLE BADGE --}}
                    <div class="my-2">
                        @if($user->role === 'admin')
                            <span class="badge px-3 py-2 rounded-pill small" style="background: rgba(212, 175, 55, 0.15); color: #b58105; border: 1px solid rgba(212, 175, 55, 0.3);">
                                <i class="fas fa-crown me-1 text-warning"></i> Quản trị viên
                            </span>
                        @else
                            <span class="badge px-3 py-2 rounded-pill small" style="background: rgba(0, 180, 216, 0.1); color: #0077b6; border: 1px solid rgba(0, 180, 216, 0.2);">
                                <i class="fas fa-gem me-1 text-info"></i> Thành viên Premium
                            </span>
                        @endif
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3 small">
                        @if($user->status === 'active')
                            <span class="text-success fw-bold d-inline-flex align-items-center gap-2">
                                <span class="bg-success rounded-circle shadow-sm" style="width: 8px; height: 8px; display: inline-block; box-shadow: 0 0 10px #198754;"></span>
                                Đã kích hoạt tài khoản
                            </span>
                        @else
                            <span class="text-danger fw-bold d-inline-flex align-items-center gap-2">
                                <span class="bg-danger rounded-circle" style="width: 8px; height: 8px; display: inline-block;"></span>
                                Bị khóa / Chưa kích hoạt
                            </span>
                        @endif
                    </div>

                    <hr class="my-4 opacity-50">

                    {{-- QUICK STATS --}}
                    <div class="d-grid gap-3 text-start small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Ngày tham gia:</span>
                            <span class="fw-bold text-dark">{{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Giới tính:</span>
                            <span class="fw-bold text-dark">
                                @if($user->gender === 'male') Nam
                                @elseif($user->gender === 'female') Nữ
                                @elseif($user->gender === 'other') Khác
                                @else Chưa chọn
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ĐƠN HÀNG STATS BOX --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-suitcase-rolling me-2 text-primary"></i>Hành trình của bạn</h5>
                <div class="row g-2 text-center">
                    <div class="col-6 mb-2">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                            <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
                            <div class="text-muted" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700;">Đã Đặt</div>
                        </div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="p-3 rounded-3" style="background: rgba(40, 167, 69, 0.05); border: 1px solid rgba(40, 167, 69, 0.1);">
                            <div class="fs-4 fw-bold text-success">{{ $stats['confirmed'] }}</div>
                            <div class="text-muted text-success" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700;">Đã Duyệt</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background: rgba(255, 193, 7, 0.05); border: 1px solid rgba(255, 193, 7, 0.1);">
                            <div class="fs-4 fw-bold text-warning">{{ $stats['pending'] }}</div>
                            <div class="text-muted text-warning" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700;">Chờ Duyệt</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.1);">
                            <div class="fs-4 fw-bold text-danger">{{ $stats['cancelled'] }}</div>
                            <div class="text-muted text-danger" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700;">Đã Hủy</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BÊN PHẢI: FORM CHỈNH SỬA & MẬT KHẨU --}}
        <div class="col-lg-8">
            
            {{-- FORM: THÔNG TIN HỒ SƠ --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <div class="card-header bg-white border-0 p-0 mb-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="fas fa-user-edit me-2 text-primary"></i>Thông tin cá nhân</h5>
                    <p class="text-muted small mb-0">Cập nhật hồ sơ của bạn để HK Travel phục vụ tốt hơn.</p>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">HỌ VÀ TÊN <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control border-2 rounded-3" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">EMAIL (Không thể thay đổi)</label>
                            <input type="email" class="form-control border-2 rounded-3 bg-light" value="{{ $user->email }}" disabled readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">SỐ ĐIỆN THOẠI</label>
                            <input type="text" name="phone" class="form-control border-2 rounded-3" value="{{ old('phone', $user->phone) }}" placeholder="Ví dụ: 0912345678">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">GIỚI TÍNH</label>
                            <select name="gender" class="form-select border-2 rounded-3">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">NGÀY SINH</label>
                            <input type="date" name="date_of_birth" class="form-control border-2 rounded-3" value="{{ old('date_of_birth', $user->date_of_birth) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">ĐỊA CHỈ</label>
                            <input type="text" name="address" class="form-control border-2 rounded-3" value="{{ old('address', $user->address) }}" placeholder="Ví dụ: Hoàn Kiếm, Hà Nội">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm" style="background: var(--primary); border: none;">LƯU THAY ĐỔI</button>
                    </div>
                </form>
            </div>

            {{-- FORM: ĐỔI MẬT KHẨU BẢO MẬT --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="card-header bg-white border-0 p-0 mb-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="fas fa-key me-2 text-danger"></i>Đổi mật khẩu bảo mật</h5>
                    <p class="text-muted small mb-0">Đổi mật khẩu định kỳ để nâng cao tính bảo mật cho tài khoản.</p>
                </div>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">MẬT KHẨU HIỆN TẠI</label>
                            <input type="password" name="current_password" class="form-control border-2 rounded-3" placeholder="••••••••" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">MẬT KHẨU MỚI</label>
                            <input type="password" name="password" class="form-control border-2 rounded-3" placeholder="Tối thiểu 8 ký tự (bao gồm chữ & số)" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">XÁC NHẬN MẬT KHẨU MỚI</label>
                            <input type="password" name="password_confirmation" class="form-control border-2 rounded-3" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-dark rounded-pill px-5 fw-bold shadow-sm">CẬP NHẬT MẬT KHẨU</button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
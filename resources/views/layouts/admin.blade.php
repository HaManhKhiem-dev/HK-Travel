<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        #pjax-loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #d4af37, #00b4d8);
            z-index: 9999;
            width: 0;
            opacity: 0;
            transition: width 0.4s cubic-bezier(0.075, 0.82, 0.165, 1), opacity 0.2s;
        }
        #pjax-loading-bar.loading {
            width: 75%;
            opacity: 1;
        }
        #pjax-loading-bar.done {
            width: 100%;
            opacity: 1;
            transition: width 0.2s ease, opacity 0.2s 0.2s;
        }
    </style>
</head>
<body>
<div id="pjax-loading-bar"></div>

<div class="sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <a class="brand-luxury text-decoration-none" href="/">
            <img src="{{ asset('images/logo.png') }}?v=3" alt="HK-Travel" class="me-2" style="height: 32px; width: auto; object-fit: contain; filter: drop-shadow(0 2px 6px rgba(212, 175, 55, 0.2));">
            <div class="brand-text">
                <span class="brand-hk text-white" style="font-size: 20px;">HK</span>
                <span class="brand-travel ms-2" style="font-size: 21px;">Travel</span>
            </div>
        </a>
    </div>
    
    <ul class="nav-admin">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Người dùng
            </a>
        </li>
        <li>
            <a href="{{ route('admin.hotels.index') }}" class="{{ request()->is('admin/hotels*') ? 'active' : '' }}">
                <i class="fas fa-city"></i> Khách sạn
            </a>
        </li>
        <li>
            <a href="{{ route('admin.rooms.index') }}" class="{{ request()->is('admin/rooms*') ? 'active' : '' }}">
                <i class="fas fa-hotel"></i> Phòng nghỉ
            </a>
        </li>
        <li>
            <a href="{{ route('admin.bookings.index') }}" class="{{ request()->is('admin/bookings*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Đơn đặt phòng
            </a>
        </li>
        <li>
            <a href="{{ route('admin.reports.revenue') }}" class="{{ request()->is('admin/reports/revenue') ? 'active' : '' }}">
                <i class="fas fa-sack-dollar"></i> Báo cáo doanh thu
            </a>
        </li>
        <li>
            <a href="{{ route('admin.contacts.index') }}" class="{{ request()->is('admin/contacts*') ? 'active' : '' }}">
                <i class="fas fa-envelope-open-text"></i> Liên hệ khách hàng
            </a>
        </li>
        <li class="mt-4 pt-3 border-top border-secondary border-opacity-25">
            <a href="/" target="_blank">
                <i class="fas fa-external-link-alt"></i> Xem Website
            </a>
        </li>
    </ul>
</div>

<div class="main-wrapper">
    <header class="topbar">
        <button class="btn d-lg-none me-auto" onclick="toggleMenu()">
            <i class="fas fa-bars fs-4"></i>
        </button>

        <div class="user-info d-flex align-items-center">
            <span class="me-3 fw-semibold text-secondary">{{ auth()->user()->name ?? 'Admin User' }}</span>
            <div class="dropdown">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'A' }}&background=4e73df&color=fff" 
                     class="rounded-circle shadow-sm dropdown-toggle" 
                     id="userMenu" data-bs-toggle="dropdown" 
                     style="cursor: pointer; width: 40px;">
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3">
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user-edit me-2"></i>Sửa hồ sơ</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger py-2" type="submit">
                                <i class="fas fa-power-off me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="content-body">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleMenu() {
        document.getElementById('adminSidebar').classList.toggle('show');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const mainContent = document.querySelector('.content-body');
        const loadingBar = document.getElementById('pjax-loading-bar');
        
        function startLoading() {
            if (loadingBar) {
                loadingBar.className = 'loading';
            }
        }
        
        function stopLoading() {
            if (loadingBar) {
                loadingBar.className = 'done';
                setTimeout(() => {
                    loadingBar.className = '';
                }, 300);
            }
        }
        
        async function loadPage(url, pushState = true) {
            startLoading();
            
            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error('Failed to fetch page');
                const html = await response.text();
                
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Cập nhật Title
                document.title = doc.title;
                
                // Cập nhật Nội dung content-body
                const newContent = doc.querySelector('.content-body');
                if (newContent && mainContent) {
                    mainContent.innerHTML = newContent.innerHTML;
                }
                
                // Cập nhật Sidebar (để giữ trạng thái class active chính xác)
                const newSidebar = doc.querySelector('.sidebar');
                const currentSidebar = document.querySelector('.sidebar');
                if (newSidebar && currentSidebar) {
                    currentSidebar.innerHTML = newSidebar.innerHTML;
                }
                
                // Push url vào history
                if (pushState) {
                    history.pushState({ url }, '', url);
                }
                
                // Chạy lại các đoạn script trong trang mới nạp (ví dụ Chart.js, CKEditor)
                if (mainContent) {
                    const scripts = mainContent.querySelectorAll('script');
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                }
                
                stopLoading();
            } catch (error) {
                console.error('AJAX Load error, falling back to full page load:', error);
                stopLoading();
                window.location.href = url;
            }
        }
        
        // Chặn sự kiện click trên các link liên kết của Admin
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link) return;
            
            const url = link.getAttribute('href');
            const isExternal = link.target === '_blank' || (url && (url.startsWith('http') && !url.includes(window.location.hostname)));
            const isLogoutOrAction = url && (url.includes('logout') || url.startsWith('javascript:') || url.includes('#') || url === '');
            
            if (url && !isExternal && !isLogoutOrAction) {
                // Chỉ Pjax đối với các link nội bộ thuộc vùng admin
                const isLocalAdmin = url.includes('/admin') || (url.startsWith('/') && window.location.pathname.startsWith('/admin'));
                if (isLocalAdmin) {
                    e.preventDefault();
                    loadPage(url);
                }
            }
        });
        
        // Bắt sự kiện back/forward của trình duyệt
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.url) {
                loadPage(e.state.url, false);
            } else {
                loadPage(window.location.pathname + window.location.search, false);
            }
        });
    });
</script>

</body>
</html>

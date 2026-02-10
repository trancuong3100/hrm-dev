<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <style>
        /* CSS tuỳ chỉnh cho Sidebar nếu cần */
        #dashboard-menu {
            position: fixed;
            height: 100%;
            z-index: 11;
        }
        @media screen and (max-width: 991px) {
            #dashboard-menu {
                height: auto;
                width: 100%;
            }
            #main-content {
                margin-top: 60px;
            }
        }
    </style>
</head>
<body class="bg-light">

    <div class="container-fluid bg-dark text-light p-3 d-flex align-items-center justify-content-between sticky-top">
        <h3 class="mb-0 fw-bold h-font">VietChill</h3>
        <a href="{{ route('admin.logout') }}" class="btn btn-light btn-sm">Đăng xuất</a>
    </div>

    <div class="container-fluid" id="main-content">
        <div class="row">
            
            <div class="col-lg-2 bg-dark border-top border-3 border-secondary" id="dashboard-menu">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <div class="container-fluid flex-lg-column align-items-stretch">
                        <h4 class="mt-2 text-light">Trang quản lý</h4>
                        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="adminDropdown">
                            <ul class="nav nav-pills flex-column">
                                
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Bảng theo dõi</a>
                                </li>

                                <li class="nav-item">
                                    <button class="btn text-white px-3 w-100 shadow-none text-start d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#bookingLinks">
                                        <span>Bookings</span>
                                        <span><i class="bi bi-caret-down-fill"></i></span>
                                    </button>
                                    <div class="collapse show px-3 small mb-1" id="bookingLinks">
                                        <ul class="nav nav-pills flex-column rounded border border-secondary">
                                            <li class="nav-item">
                                                <a class="nav-link text-white {{ request()->routeIs('admin.new_bookings') ? 'active' : '' }}" href="{{ route('admin.new_bookings') }}">Lượt đặt mới</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-white {{ request()->routeIs('admin.refund_bookings') ? 'active' : '' }}" href="{{ route('admin.refund_bookings') }}">Hoàn tiền</a>
                                            </li>
                                            </ul>
                                    </div>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">Người dùng</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.user_queries') ? 'active' : '' }}" href="{{ route('admin.user_queries') }}">Tin nhắn</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.rate_reviews') ? 'active' : '' }}" href="{{ route('admin.rate_reviews') }}">Đánh giá</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.rooms') ? 'active' : '' }}" href="{{ route('admin.rooms') }}">Danh sách phòng</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">Cài đặt trang</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Các biến Global cho JS
        const analyticsUrl = "{{ route('admin.dashboard.analytics') }}"; 
        const csrfToken = "{{ csrf_token() }}";
    </script>
    @yield('scripts')

</body>
</html>
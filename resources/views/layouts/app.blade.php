<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $settings_r->site_title }} - @yield('title', 'Trang chủ')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    
    <style>
        /* Custom Alert CSS */
        .custom-alert { position: fixed; top: 80px; right: 25px; z-index: 1111; }
    </style>
</head>
<body class="bg-light">

    <nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
      <div class="container-fluid">
        <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="{{ route('index') }}">{{ $settings_r->site_title }}</a>
        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link me-2" href="{{ route('index') }}">Trang chủ</a>
            </li>
            <li class="nav-item">
              {{-- Giả sử bạn đã đặt tên route là 'rooms' --}}
              <a class="nav-link me-2" href="{{ route('rooms') }}">Danh sách phòng</a>
            </li>
            <li class="nav-item">
              <a class="nav-link me-2" href="{{ route('facilities') }}">Tiện ích</a>
            </li>
            <li class="nav-item">
              <a class="nav-link me-2" href="{{ route('contact') }}">Liên hệ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('about') }}">Về chúng tôi</a>
            </li>
          </ul>
          <div class="d-flex">
            @auth
                <div class="btn-group">
                  <button type="button" class="btn btn-outline-dark shadow-none dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                    {{-- Lấy ảnh user, nếu không có dùng ảnh mặc định --}}
                    <img src="{{ asset('images/users/' . Auth::user()->profile) }}" style="width: 25px; height: 25px;" class="me-1 rounded-circle">
                    {{ Auth::user()->name }}
                  </button>
                  <ul class="dropdown-menu dropdown-menu-lg-end">
                    <li><a class="dropdown-item" href="{{ route('user.profile') }}">Hồ sơ cá nhân</a></li>
                    <li><a class="dropdown-item" href="{{ route('user.bookings') }}">Lịch sử đặt phòng</a></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('user.logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Đăng xuất
                        </a>
                        <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                  </ul>
                </div>
            @else
                <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                  Đăng nhập
                </button>
                <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#registerModal">
                  Đăng ký
                </button>
            @endauth
          </div>
        </div>
      </div>
    </nav>

    <div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="login-form">
            @csrf 
            <div class="modal-header">
              <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-circle fs-3 me-2"></i> Đăng nhập
              </h5>
              <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Email / Số điện thoại</label>
                <input type="text" name="email_mob" required class="form-control shadow-none">
              </div>
              <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" required class="form-control shadow-none">
              </div>
              <div class="d-flex align-items-center justify-content-between mb-2">
                <button type="submit" class="btn btn-dark shadow-none">Tiếp tục</button>
                <button type="button" class="btn text-secondary text-decoration-none shadow-none p-0" data-bs-toggle="modal" data-bs-target="#forgotModal" data-bs-dismiss="modal">
                  Bạn quên mật khẩu?
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form id="register-form" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-lines-fill fs-3 me-2"></i> Đăng ký
              </h5>
              <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Tên</label>
                    <input name="name" type="text" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input name="phonenum" type="number" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Ảnh đại diện</label>
                    <input name="profile" type="file" accept=".jpg, .jpeg, .png, .webp" class="form-control shadow-none">
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <textarea name="address" class="form-control shadow-none" rows="1" required></textarea>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Mã bưu chính (Pincode)</label>
                    <input name="pincode" type="number" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Sinh nhật</label>
                    <input name="dob" type="date" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input name="password" type="password" class="form-control shadow-none" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Xác nhận mật khẩu</label>
                    <input name="password_confirmation" type="password" class="form-control shadow-none" required>
                  </div>
                </div>
              </div>
              <div class="text-center my-1">
                <button type="submit" class="btn btn-dark shadow-none">Đăng ký</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="forgotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="forgot-form">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-circle fs-3 me-2"></i> Quên mật khẩu
              </h5>
            </div>
            <div class="modal-body">
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                Ghi chú: Liên kết sẽ được gửi tới địa chỉ email của bạn để tạo lại mật khẩu!
              </span>
              <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" required class="form-control shadow-none">
              </div>
              <div class="mb-2 text-end">
                <button type="button" class="btn shadow-none p-0 me-2" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">
                  Huỷ
                </button>
                <button type="submit" class="btn btn-dark shadow-none">Gửi</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    @yield('content')

    <div class="container-fluid bg-white mt-5">
      <div class="row">
        <div class="col-lg-4 p-4">
          <h3 class="h-font fw-bold fs-3 mb-2">{{ $settings_r->site_title }}</h3>
          <p>{{ $settings_r->site_about }}</p>
        </div>
        <div class="col-lg-4 p-4">
          <h5 class="mb-3">Liên kết</h5>
          <a href="{{ route('index') }}" class="d-inline-block mb-2 text-dark text-decoration-none">Trang chủ</a> <br>
          <a href="{{ route('rooms') }}" class="d-inline-block mb-2 text-dark text-decoration-none">Danh sách phòng</a> <br>
          <a href="{{ route('facilities') }}" class="d-inline-block mb-2 text-dark text-decoration-none">Tiện ích</a> <br>
          <a href="{{ route('contact') }}" class="d-inline-block mb-2 text-dark text-decoration-none">Liên hệ</a> <br>
          <a href="{{ route('about') }}" class="d-inline-block mb-2 text-dark text-decoration-none">Về chúng tôi</a>
        </div>
        <div class="col-lg-4 p-4">
            <h5 class="mb-3">Theo dõi chúng tôi</h5>
            @if($contact_r->tw != '')
                <a href="{{ $contact_r->tw }}" class="d-inline-block text-dark text-decoration-none mb-2">
                    <i class="bi bi-twitter me-1"></i> Twitter
                </a><br>
            @endif
            <a href="{{ $contact_r->fb }}" class="d-inline-block text-dark text-decoration-none mb-2">
              <i class="bi bi-facebook me-1"></i> Facebook
            </a><br>
            <a href="{{ $contact_r->insta }}" class="d-inline-block text-dark text-decoration-none">
              <i class="bi bi-instagram me-1"></i> Instagram
            </a><br>
        </div>
      </div>
    </div>

    <h6 class="text-center bg-dark text-white p-3 m-0">Đồ án môn học Lập Trình Web - NTTU</h6>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Hàm hiển thị Alert Custom
      function alert(type, msg, position='body') {
        let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
        let element = document.createElement('div');
        element.innerHTML = `
          <div class="alert ${bs_class} alert-dismissible fade show" role="alert">
            <strong class="me-3">${msg}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        `;
        if(position=='body'){
          document.body.append(element);
          element.classList.add('custom-alert');
        } else {
          document.getElementById(position).appendChild(element);
        }
        setTimeout(() => element.remove(), 3000);
      }

      // Hàm Active Menu
      function setActive() {
        let navbar = document.getElementById('nav-bar');
        let a_tags = navbar.getElementsByTagName('a');
        for(let i=0; i<a_tags.length; i++) {
          if(a_tags[i].href == document.location.href){
            a_tags[i].classList.add('active');
          }
        }
      }
      setActive();

      // ---- Xử lý AJAX Đăng ký (Register) ----
      let register_form = document.getElementById('register-form');
      register_form.addEventListener('submit', function(e){
        e.preventDefault();
        let data = new FormData(this);

        // Gọi route Laravel (bạn cần tạo route này)
        fetch("{{ route('user.register') }}", {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.status == 'success') {
                alert('success', "Đăng ký thành công!");
                register_form.reset();
                var myModal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
                myModal.hide();
            } else {
                // Hiển thị lỗi từ Laravel trả về
                alert('error', data.message || "Đăng ký thất bại!");
            }
        })
        .catch(error => console.error('Error:', error));
      });

      // ---- Xử lý AJAX Đăng nhập (Login) ----
      let login_form = document.getElementById('login-form');
      login_form.addEventListener('submit', function(e) {
        e.preventDefault();
        let data = new FormData(this);

        fetch("{{ route('user.login') }}", {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(result => {
            if(result.status === 'success') {
                alert('success', 'Đăng nhập thành công!');
                window.location.href = "{{ route('index') }}";
            } else {
                alert('error', result.message || 'Đăng nhập thất bại!');
            }
        })
        .catch(error => console.error('Error:', error));
      });

      // Check Login khi đặt phòng
      function checkLoginToBook(status, room_id){
        if(status){
          window.location.href = "{{ url('/confirm-booking') }}/" + room_id;
        } else {
          alert('error', 'Vui lòng đăng nhập để đặt phòng!');
        }
      }
    </script>
</body>
</html>
@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')

  <div class="container">
    <div class="row">

      <div class="col-12 my-5 px-4">
        <h2 class="fw-bold">Thông tin của tôi</h2>
        <div style="font-size: 14px;">
          <a href="{{ route('index') }}" class="text-secondary text-decoration-none">Trang chủ</a>
          <span class="text-secondary"> > </span>
          <a href="#" class="text-secondary text-decoration-none">Hồ sơ cá nhân</a>
        </div>
      </div>
      
      <div class="col-12 mb-5 px-4">
        <div class="bg-white p-3 p-md-4 rounded shadow-sm">
          <form id="info-form">
            @csrf
            <h5 class="mb-3 fw-bold">Thông tin cơ bản</h5>
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Tên</label>
                <input name="name" type="text" value="{{ Auth::user()->name }}" class="form-control shadow-none" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input name="phonenum" type="number" value="{{ Auth::user()->phonenum }}" class="form-control shadow-none" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Ngày sinh</label>
                <input name="dob" type="date" value="{{ Auth::user()->dob }}" class="form-control shadow-none" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Mã bưu chính (Pincode)</label>
                <input name="pincode" type="number" value="{{ Auth::user()->pincode }}" class="form-control shadow-none" required>
              </div>
              <div class="col-md-8 mb-4">
                <label class="form-label">Địa chỉ</label>
                <textarea name="address" class="form-control shadow-none" rows="1" required>{{ Auth::user()->address }}</textarea>
              </div>
            </div>
            <button type="submit" class="btn text-white custom-bg shadow-none">Lưu thay đổi</button>
          </form>
        </div>
      </div>

      <div class="col-md-4 mb-5 px-4">
        <div class="bg-white p-3 p-md-4 rounded shadow-sm">
          <form id="profile-form" enctype="multipart/form-data">
            @csrf
            <h5 class="mb-3 fw-bold">Ảnh đại diện</h5>
            <img src="{{ asset('images/users/' . Auth::user()->profile) }}" class="rounded-circle img-fluid mb-3">

            <label class="form-label">Cập nhật ảnh mới</label>
            <input name="profile" type="file" accept=".jpg, .jpeg, .png, .webp" class="mb-4 form-control shadow-none" required>

            <button type="submit" class="btn text-white custom-bg shadow-none">Lưu thay đổi</button>
          </form>
        </div>
      </div>

      <div class="col-md-8 mb-5 px-4">
        <div class="bg-white p-3 p-md-4 rounded shadow-sm">
          <form id="pass-form">
            @csrf
            <h5 class="mb-3 fw-bold">Đổi mật khẩu</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <input name="new_pass" type="password" class="form-control shadow-none" required>
              </div>
              <div class="col-md-6 mb-4">
                <label class="form-label">Xác nhận mật khẩu mới</label>
                <input name="confirm_pass" type="password" class="form-control shadow-none" required>
              </div>
            </div>
            <button type="submit" class="btn text-white custom-bg shadow-none">Lưu thay đổi</button>
          </form>
        </div>
      </div>

    </div>
  </div>

  <script>
    // 1. Xử lý cập nhật thông tin
    let info_form = document.getElementById('info-form');
    info_form.addEventListener('submit', function(e){
      e.preventDefault();
      let data = new FormData(this);

      fetch("{{ route('user.profile.update_info') }}", {
          method: 'POST',
          body: data
      })
      .then(response => response.json())
      .then(result => {
          if(result.status == 'success'){
             alert('success', result.message);
          } else {
             alert('error', result.message);
          }
      })
      .catch(err => console.log(err));
    });

    // 2. Xử lý cập nhật ảnh đại diện
    let profile_form = document.getElementById('profile-form');
    profile_form.addEventListener('submit', function(e){
      e.preventDefault();
      let data = new FormData(this);

      fetch("{{ route('user.profile.update_picture') }}", {
          method: 'POST',
          body: data
      })
      .then(response => response.json())
      .then(result => {
          if(result.status == 'success'){
             alert('success', result.message);
             setTimeout(() => window.location.reload(), 1000); // Load lại trang để thấy ảnh mới
          } else {
             alert('error', result.message || "Lỗi tải ảnh!");
          }
      })
      .catch(err => console.log(err));
    });

    // 3. Xử lý đổi mật khẩu
    let pass_form = document.getElementById('pass-form');
    pass_form.addEventListener('submit', function(e){
      e.preventDefault();
      let new_pass = pass_form.elements['new_pass'].value;
      let confirm_pass = pass_form.elements['confirm_pass'].value;

      if(new_pass != confirm_pass){
        alert('error', 'Mật khẩu xác nhận không trùng khớp!');
        return;
      }

      let data = new FormData(this);

      fetch("{{ route('user.profile.update_password') }}", {
          method: 'POST',
          body: data
      })
      .then(response => response.json())
      .then(result => {
          if(result.status == 'success'){
             alert('success', result.message);
             pass_form.reset();
          } else {
             alert('error', result.message);
          }
      })
      .catch(err => console.log(err));
    });

  </script>

@endsection
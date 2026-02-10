@extends('layouts.app')

@section('title', 'Liên hệ')

@section('content')

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">LIÊN HỆ</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Chúng tôi luôn sẵn sàng hỗ trợ bạn! <br>
      Liên hệ ngay qua hotline, email, hoặc biểu mẫu trực tuyến để được tư vấn và giải đáp thắc mắc. <br>
      Đội ngũ của chúng tôi sẽ phản hồi nhanh chóng, đảm bảo mang đến sự hài lòng cho quý khách.
    </p>
  </div>

  <div class="container">
    <div class="row">
      
      <div class="col-lg-6 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4">
          <iframe class="w-100 rounded mb-4" height="320px" src="{{ $contact_r->iframe }}" loading="lazy"></iframe>

          <h5>Địa chỉ</h5>
          <a href="{{ $contact_r->gmap }}" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
            <i class="bi bi-geo-alt-fill"></i> {{ $contact_r->address }}
          </a>

          <h5 class="mt-4">Tổng đài viên</h5>
          <a href="tel: +{{ $contact_r->pn1 }}" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +{{ $contact_r->pn1 }}
          </a>
          <br>

          <h5 class="mt-4">Email</h5>
          <a href="mailto: {{ $contact_r->email }}" class="d-inline-block text-decoration-none text-dark">
            <i class="bi bi-envelope-fill"></i> {{ $contact_r->email }}
          </a>

          <h5 class="mt-4">Theo dõi chúng tôi</h5>
          
          @if($contact_r->tw != '')
            <a href="{{ $contact_r->tw }}" class="d-inline-block text-dark fs-5 me-2">
              <i class="bi bi-twitter me-1"></i>
            </a>
          @endif

          <a href="{{ $contact_r->fb }}" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-facebook me-1"></i>
          </a>
          
          <a href="{{ $contact_r->insta }}" class="d-inline-block text-dark fs-5">
            <i class="bi bi-instagram me-1"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-6 col-md-6 px-4">
        <div class="bg-white rounded shadow p-4">
          
          {{-- Form gửi tin nhắn --}}
          <form method="POST" action="{{ route('contact.send') }}">
            @csrf
            
            <h5 class="fw-bold h-font">Để lại lời nhắn</h5>
            
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Tên</label>
              <input name="name" required type="text" class="form-control shadow-none">
            </div>
            
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Email</label>
              <input name="email" required type="email" class="form-control shadow-none">
            </div>
            
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Tiêu đề</label>
              <input name="subject" required type="text" class="form-control shadow-none">
            </div>
            
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Nội dung</label>
              <textarea name="message" required class="form-control shadow-none" rows="5" style="resize: none;"></textarea>
            </div>
            
            <button type="submit" class="btn text-white custom-bg mt-3">Gửi</button>
          </form>

        </div>
      </div>
    </div>
  </div>

  {{-- Script hiển thị thông báo (Dùng hàm alert custom trong app.blade.php) --}}
  <script>
    @if(session('success'))
        // Gọi hàm alert() đã định nghĩa ở layout app
        alert('success', "{{ session('success') }}");
    @endif

    @if(session('error'))
        alert('error', "{{ session('error') }}");
    @endif
  </script>

@endsection
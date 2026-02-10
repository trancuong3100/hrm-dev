@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

  <div class="container-fluid px-lg-4 mt-4">
    <div class="swiper swiper-container">
      <div class="swiper-wrapper">
        @foreach($carousels as $carousel)
          <div class="swiper-slide">
            {{-- Lưu ý: Kiểm tra lại đường dẫn ảnh trong folder public của bạn --}}
            <img src="{{ asset('images/carousel/' . $carousel->image) }}" class="w-100 d-block">
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="container availability-form">
    <div class="row">
      <div class="col-lg-12 bg-white shadow p-4 rounded">
        <h5 class="mb-4 fw-bold h-font">Tiến hành đặt phòng</h5>
        <form action="{{ route('rooms') }}" method="GET">
          <div class="row align-items-end">
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight: 500;">Nhận phòng</label>
              <input type="date" class="form-control shadow-none" name="checkin" required>
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight: 500;">Trả phòng</label>
              <input type="date" class="form-control shadow-none" name="checkout" required>
            </div>
            <div class="col-lg-2 mb-3">
              <label class="form-label" style="font-weight: 500;">Người lớn</label>
              <select class="form-select shadow-none" name="adult">
                @for($i = 1; $i <= $max_adult; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
              </select>
            </div>
            <div class="col-lg-2 mb-3">
              <label class="form-label" style="font-weight: 500;">Trẻ em</label>
              <select class="form-select shadow-none" name="children">
                @for($i = 1; $i <= $max_children; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
              </select>
            </div>
            
            <div class="col-lg-2 mb-lg-3 mt-2">
              <button type="submit" class="btn text-white shadow-none custom-bg">Tìm kiếm</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Danh sách phòng</h2>

  <div class="container">
    <div class="row">
      @foreach($rooms as $room)
        <div class="col-lg-4 col-md-6 my-3">
          <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
            
            {{-- Lấy ảnh thumbnail (đã xử lý trong Model Room) --}}
            <img src="{{ asset('images/rooms/' . $room->thumbnail) }}" class="card-img-top">
            
            <div class="card-body">
              <h5>{{ $room->name }}</h5>
              <h6 class="mb-4">{{ number_format($room->price) }} VND / đêm</h6>
              
              <div class="features mb-4">
                <h6 class="mb-1">Không gian</h6>
                @foreach($room->features as $fea)
                    <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                        {{ $fea->name }}
                    </span>
                @endforeach
              </div>

              <div class="facilities mb-4">
                <h6 class="mb-1">Tiện ích</h6>
                @foreach($room->facilities as $fac)
                    <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                        {{ $fac->name }}
                    </span>
                @endforeach
              </div>

              <div class="guests mb-4">
                <h6 class="mb-1">Khách tối đa</h6>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  {{ $room->adult }} Người lớn
                </span>
                <span class="badge rounded-pill bg-light text-dark text-wrap">
                  {{ $room->children }} Trẻ em
                </span>
              </div>

              @php
                  // Tính toán rating trung bình ngay trong View nếu chưa có trong Controller
                  $avg_rating = $room->ratings->avg('rating');
                  $full_stars = floor($avg_rating);
              @endphp

              @if($avg_rating > 0)
                  <div class="rating mb-4">
                    <h6 class="mb-1">Đánh giá</h6>
                    <span class="badge rounded-pill bg-light">
                        @for($i = 0; $i < $full_stars; $i++)
                            <i class='bi bi-star-fill text-warning'></i>
                        @endfor
                    </span>
                  </div>
              @endif

              <div class="d-flex justify-content-evenly mb-2">
                @auth
                    <a href="{{ route('room.confirm', $room->id) }}" class='btn btn-sm text-white custom-bg shadow-none'>Đặt ngay</a>
                @else
                    <button onclick="checkLoginToBook(0, {{ $room->id }})" class='btn btn-sm text-white custom-bg shadow-none'>Đặt ngay</button>
                @endauth
                
                <a href="{{ route('room.detail', $room->id) }}" class="btn btn-sm btn-outline-dark shadow-none">Chi tiết</a>
              </div>

            </div>
          </div>
        </div>
      @endforeach

      <div class="col-lg-12 text-center mt-5">
        <a href="{{ route('rooms') }}" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Tìm hiểu thêm >>></a>
      </div>
    </div>
  </div>

  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Các tiện ích</h2>

  <div class="container">
    <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
      @foreach($facilities as $facility)
        <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
          {{-- Ảnh tiện ích --}}
          <img src="{{ asset('images/facilities/' . $facility->icon) }}" width="60px">
          <h5 class="mt-3">{{ $facility->name }}</h5>
        </div>
      @endforeach

      <div class="col-lg-12 text-center mt-5">
        <a href="{{ route('facilities') }}" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Tìm hiểu thêm >>></a>
      </div>
    </div>
  </div>

  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Đánh giá dịch vụ</h2>

  <div class="container mt-5">
    <div class="swiper swiper-testimonials">
      <div class="swiper-wrapper mb-5">
        
        @if($reviews->count() == 0)
            <p class="text-center">Chưa có đánh giá nào!</p>
        @else
            @foreach($reviews as $review)
                <div class="swiper-slide bg-white p-4">
                  <div class="profile d-flex align-items-center mb-3">
                    {{-- Avatar user --}}
                    <img src="{{ asset('images/users/' . $review->user->profile) }}" class="rounded-circle" loading="lazy" width="30px">
                    <h6 class="m-0 ms-2">{{ $review->user->name }}</h6>
                  </div>
                  <p>
                    {{ $review->review }}
                  </p>
                  <div class="rating">
                    @for($i = 0; $i < $review->rating; $i++)
                        <i class='bi bi-star-fill text-warning'></i>
                    @endfor
                  </div>
                </div>
            @endforeach
        @endif

      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Liên hệ</h2>

  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
        <iframe class="w-100 rounded" height="320px" src="{{ $contact_r->iframe }}" loading="lazy"></iframe>
      </div>
      <div class="col-lg-4 col-md-4">
        <div class="bg-white p-4 rounded mb-4">
          <h5>Tổng đài viên</h5>
          <a href="tel: +{{ $contact_r->pn1 }}" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +{{ $contact_r->pn1 }}
          </a>
        </div>
        <div class="bg-white p-4 rounded mb-2">
          <h5>Theo dõi chúng tôi</h5>
          
          @if($contact_r->tw != '')
            <a href="{{ $contact_r->tw }}" class="d-inline-block mb-3">
              <span class="badge bg-light text-dark fs-6 p-2"> 
              <i class="bi bi-twitter me-1"></i> Twitter
              </span>
            </a>
            <br>
          @endif

          <a href="{{ $contact_r->fb }}" class="d-inline-block mb-3">
            <span class="badge bg-light text-dark fs-6 p-2"> 
            <i class="bi bi-facebook me-1"></i> Facebook
            </span>
          </a>
          <br>
          
          <a href="{{ $contact_r->insta }}" class="d-inline-block">
            <span class="badge bg-light text-dark fs-6 p-2"> 
            <i class="bi bi-instagram me-1"></i> Instagram
            </span>
          </a>
        </div>
        <div class="p-4 rounded">
            <a href="{{ route('about') }}" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Tìm hiểu thêm >>></a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

  <script>
    var swiper = new Swiper(".swiper-container", {
      spaceBetween: 30,
      effect: "fade",
      loop: true,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
      }
    });

    var swiper = new Swiper(".swiper-testimonials", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      slidesPerView: "3",
      loop: true,
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      breakpoints: {
        320: {
          slidesPerView: 1,
        },
        640: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
      }
    });
  </script>

@endsection
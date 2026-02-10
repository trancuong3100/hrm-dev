@extends('layouts.app')

@section('title', 'Về chúng tôi')

@section('content')

  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">

  <style>
    .box{
      border-top-color: var(--teal) !important;
    }
  </style>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">VỀ CHÚNG TÔI</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Sinh viên K67 - Trường Đại học Mỏ Địa Chất - Khoa Công nghệ Thông tin <br>
      Nhóm 6 - DACNPM - Đề tài: Phần mềm đặt phòng khách sạn trực tuyến <br>
    </p>
  </div>

  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
        <h3 class="mb-3">Lời cảm ơn</h3>
        <p>
        Chúng em xin được bày tỏ lòng biết ơn đến các thầy, cô trường Đại học Nguyên Tất Thành khoa Công Nghệ Thông Tin đã giúp đỡ, hỗ trợ nhiệt tình trong suốt quá trình học. <br><br>
        Đặc biệt gửi lời cảm ơn đến cô Nguyễn Thị Hoài Thu đã trực tiếp giúp đỡ, hỗ trợ, hướng dẫn em hoàn thành khóa luận này.
        </p>
      </div>
      <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
        {{-- Lưu ý đường dẫn ảnh --}}
        <img src="{{ asset('images/about/about.jpg') }}" class="w-100">
      </div>
    </div>
  </div>

  <div class="container mt-5">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="{{ asset('images/about/hotel.svg') }}" width="70px">
          <h4 class="mt-3">100+ PHÒNG</h4>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="{{ asset('images/about/customers.svg') }}" width="70px">
          <h4 class="mt-3">200+ KHÁCH HÀNG</h4>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="{{ asset('images/about/rating.svg') }}" width="70px">
          <h4 class="mt-3">150+ ĐÁNH GIÁ</h4>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="{{ asset('images/about/staff.svg') }}" width="70px">
          <h4 class="mt-3">50+ NHÂN SỰ</h4>
        </div>
      </div>
    </div>
  </div>

  <h3 class="my-5 fw-bold h-font text-center">CÁC THÀNH VIÊN TRONG NHÓM</h3>

  <div class="container px-4">
    <div class="swiper mySwiper">
      <div class="swiper-wrapper mb-5">
        
        @foreach($teams as $row)
            <div class="swiper-slide bg-white text-center overflow-hidden rounded">
              {{-- Giả sử ảnh team lưu trong public/images/about/ --}}
              <img src="{{ asset('images/about/' . $row->picture) }}" class="w-100">
              <h5 class="mt-2">{{ $row->name }}</h5>
            </div>
        @endforeach

      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

  <script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 40,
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
          slidesPerView: 3,
        },
        1024: {
          slidesPerView: 3,
        },
      }
    });
  </script>

@endsection
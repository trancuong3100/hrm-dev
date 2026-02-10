@extends('layouts.app')

@section('title', $room->name . ' - Chi tiết phòng')

@section('content')

  <div class="container">
    <div class="row">

      <div class="col-12 my-5 mb-4 px-4">
        <h2 class="fw-bold">{{ $room->name }}</h2>
        <div style="font-size: 14px;">
          <a href="{{ route('index') }}" class="text-secondary text-decoration-none">Trang chủ</a>
          <span class="text-secondary"> > </span>
          <a href="{{ route('rooms') }}" class="text-secondary text-decoration-none">Danh sách phòng</a>
        </div>
      </div>

      <div class="col-lg-7 col-md-12 px-4">
        <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            
            @if($room->images->count() > 0)
                @foreach($room->images as $key => $img)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                      {{-- Đường dẫn ảnh dùng asset() --}}
                      <img src="{{ asset('images/rooms/' . $img->image) }}" class="d-block w-100 rounded">
                    </div>
                @endforeach
            @else
                {{-- Nếu không có ảnh con, hiển thị ảnh thumbnail mặc định --}}
                <div class="carousel-item active">
                  <img src="{{ asset('images/rooms/' . $room->thumbnail) }}" class="d-block w-100 rounded">
                </div>
            @endif

          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Lùi</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Tiến</span>
          </button>
        </div>
      </div>

      <div class="col-lg-5 col-md-12 px-4">
        <div class="card mb-4 border-0 shadow-sm rounded-3">
          <div class="card-body">
            
            <h4>{{ number_format($room->price) }} VND / đêm</h4>

            <div class="mb-3">
                @php
                    $avg_rating = $room->ratings->avg('rating'); // Tính trung bình sao
                    $full_stars = floor($avg_rating);
                @endphp
                
                @if($avg_rating > 0)
                    @for($i = 0; $i < $full_stars; $i++)
                        <i class='bi bi-star-fill text-warning'></i>
                    @endfor
                @endif
            </div>

            <div class="mb-3">
              <h6 class="mb-1">Không gian</h6>
              @foreach($room->features as $fea)
                  <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                    {{ $fea->name }}
                  </span>
              @endforeach
            </div>

            <div class="mb-3">
              <h6 class="mb-1">Tiện ích</h6>
              @foreach($room->facilities as $fac)
                  <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                    {{ $fac->name }}
                  </span>
              @endforeach
            </div>

            <div class="mb-3">
              <h6 class="mb-1">Khách tối đa</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
                {{ $room->adult }} Người lớn
              </span>
              <span class="badge rounded-pill bg-light text-dark text-wrap">
                {{ $room->children }} Trẻ em
              </span>
            </div>

            <div class="mb-3">
              <h6 class="mb-1">Diện tích</h6>
              <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                {{ $room->area }} m²
              </span>
            </div>

            @if(!$settings_r->shutdown)
                @auth
                    <a href="{{ route('room.confirm', $room->id) }}" class="btn w-100 text-white custom-bg shadow-none mb-1">Đặt ngay</a>
                @else
                    <button onclick='checkLoginToBook(0, {{ $room->id }})' class="btn w-100 text-white custom-bg shadow-none mb-1">Đặt ngay</button>
                @endauth
            @endif

          </div>
        </div>
      </div>

      <div class="col-12 mt-4 px-4">
        
        <div class="mb-5">
          <h5 class="fw-bold h-font">Mô tả</h5>
          <p>
            {{ $room->description }}
          </p>
        </div>

        <div>
          <h5 class="fw-bold h-font mb-3">Trải nghiệm khách hàng</h5>
          
          @if($room->ratings->count() == 0)
              <p>Chưa có đánh giá nào cho phòng này.</p>
          @else
              @foreach($room->ratings as $review)
                  <div class="mb-4">
                    <div class="d-flex align-items-center mb-2">
                      {{-- Ảnh đại diện user --}}
                      <img src="{{ asset('images/users/' . $review->user->profile) }}" class="rounded-circle" loading="lazy" width="30px">
                      <h6 class="m-0 ms-2">{{ $review->user->name }}</h6>
                    </div>
                    <p class="mb-1">
                      {{ $review->review }}
                    </p>
                    <div>
                      {{-- Hiển thị sao của từng review --}}
                      @for($i = 0; $i < $review->rating; $i++)
                        <i class='bi bi-star-fill text-warning'></i>
                      @endfor
                    </div>
                  </div>
              @endforeach
          @endif

        </div>
      </div>

    </div>
  </div>

@endsection
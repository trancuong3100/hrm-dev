@extends('layouts.app')

@section('title', 'Tiện ích')

@section('content')

<style>
  .pop:hover{
    border-top-color: var(--teal) !important;
    transform: scale(1.03);
    transition: all 0.3s;
  }
</style>

<div class="my-5 px-4">
  <h2 class="fw-bold h-font text-center">TIỆN ÍCH</h2>
  <div class="h-line bg-dark"></div>
  <p class="text-center mt-3">
    Khách sạn cung cấp đầy đủ tiện nghi hiện đại như Wi-Fi tốc độ cao, máy lạnh, truyền hình, và máy nước nóng. <br>
    Quý khách có thể thư giãn tại spa, tận hưởng không gian ban công thoáng mát, hoặc sử dụng khu bếp tiện nghi và ghế sofa êm ái. <br>
    Chúng tôi cam kết mang đến trải nghiệm nghỉ dưỡng thoải mái và trọn vẹn.
  </p>
</div>

<div class="container">
  <div class="row">
    
    @foreach($facilities as $facility)
      <div class="col-lg-4 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
          <div class="d-flex align-items-center mb-2">
            {{-- Lưu ý: Kiểm tra lại đường dẫn ảnh trong folder public của bạn --}}
            <img src="{{ asset('images/facilities/' . $facility->icon) }}" width="40px">
            <h5 class="m-0 ms-3">{{ $facility->name }}</h5>
          </div>
          <p>{{ $facility->description }}</p>
        </div>
      </div>
    @endforeach

  </div>
</div>

@endsection
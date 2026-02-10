@extends('layouts.app')

@section('title', 'Xác nhận đặt phòng')

@section('content')

  <div class="container">
    <div class="row">

      <div class="col-12 my-5 mb-4 px-4">
        <h4 class="mt-4 fw-bold h-font">XÁC NHẬN ĐẶT PHÒNG</h4>
        <div style="font-size: 14px;">
          <a href="{{ route('index') }}" class="text-secondary text-decoration-none">Trang chủ</a>
          <span class="text-secondary"> > </span>
          <a href="{{ route('rooms') }}" class="text-secondary text-decoration-none">Danh sách phòng</a>
          <span class="text-secondary"> > </span>
          <a href="#" class="text-secondary text-decoration-none">Xác nhận đặt phòng</a>
        </div>
      </div>

      <div class="col-lg-7 col-md-12 px-4">
        <div class="card p-3 shadow-sm rounded">
           {{-- Lấy ảnh thumbnail --}}
           <img src="{{ asset('images/rooms/' . $room->thumbnail) }}" class="img-fluid rounded mb-3">
           <h5>{{ $room->name }}</h5>
           <h6>{{ number_format($room->price) }} VND / đêm</h6>
        </div>
      </div>

      <div class="col-lg-5 col-md-12 px-4">
        <div class="card mb-4 border-0 shadow-sm rounded-3">
          <div class="card-body">
            
            {{-- Form trỏ đến route booking.pay_now (đã làm ở bước trước) --}}
            <form action="{{ route('booking.pay_now') }}" method="POST" id="booking_form">
              @csrf {{-- BẮT BUỘC --}}
              
              <h6 class="mb-3">Thông tin chi tiết</h6>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Tên</label>
                  <input name="name" type="text" value="{{ $user->name }}" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Số điện thoại</label>
                  <input name="phonenum" type="number" value="{{ $user->phonenum }}" class="form-control shadow-none" required>
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label">Địa chỉ</label>
                  <textarea name="address" class="form-control shadow-none" rows="1" required>{{ $user->address }}</textarea>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label class="form-label">Nhận phòng</label>
                  <input name="checkin" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                </div>
                <div class="col-md-6 mb-4">
                  <label class="form-label">Trả phòng</label>
                  <input name="checkout" onchange="check_availability()" type="date" class="form-control shadow-none" required>
                </div>
                
                <div class="col-12">
                  <div class="spinner-border text-info mb-3 d-none" id="info_loader" role="status">
                    <span class="visually-hidden">Xin vui lòng chờ...</span>
                  </div>

                  <h6 class="mb-3 text-danger" id="pay_info">Chọn ngày nhận phòng và trả phòng!</h6>

                  <button name="pay_now" type="submit" class="btn w-100 text-white custom-bg shadow-none mb-1" disabled>Thanh toán</button>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    let booking_form = document.getElementById('booking_form');
    let info_loader = document.getElementById('info_loader');
    let pay_info = document.getElementById('pay_info');

    function check_availability()
    {
      let checkin_val = booking_form.elements['checkin'].value;
      let checkout_val = booking_form.elements['checkout'].value;

      // Disable nút thanh toán khi đang check
      booking_form.elements['pay_now'].setAttribute('disabled', true);

      if(checkin_val != '' && checkout_val != '')
      {
        pay_info.classList.add('d-none');
        pay_info.classList.replace('text-dark','text-danger');
        info_loader.classList.remove('d-none');

        let data = new FormData();
        data.append('check_in', checkin_val);
        data.append('check_out', checkout_val);
        // Laravel cần CSRF Token khi gửi POST
        data.append('_token', '{{ csrf_token() }}'); 

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "{{ route('booking.check_availability') }}", true);

        xhr.onload = function()
        {
          info_loader.classList.add('d-none');
          pay_info.classList.remove('d-none');

          try {
              let data = JSON.parse(this.responseText);

              if(data.status == 'check_in_out_equal'){
                pay_info.innerText = "Ngày nhận và trả phòng không được trùng nhau!";
              }
              else if(data.status == 'check_out_earlier'){
                pay_info.innerText = "Ngày trả phòng phải sau ngày nhận phòng!";
              }
              else if(data.status == 'check_in_earlier'){
                pay_info.innerText = "Ngày nhận phòng không được nhỏ hơn ngày hiện tại!";
              }
              else if(data.status == 'unavailable'){
                pay_info.innerText = "Phòng đã có người đặt trong khoảng thời gian này!";
              }
              else if(data.status == 'available'){
                pay_info.innerHTML = "Số ngày: " + data.days + "<br>Tổng tiền: " + data.payment + " VND";
                pay_info.classList.replace('text-danger','text-dark');
                booking_form.elements['pay_now'].removeAttribute('disabled');
              }
          } catch(e) {
              console.log("Lỗi parse JSON:", e);
          }
        }

        xhr.send(data);
      }
    }
  </script>

@endsection
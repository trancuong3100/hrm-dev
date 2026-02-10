@extends('layouts.app')

@section('title', 'Lịch sử đặt phòng')

@section('content')

  <div class="container">
    <div class="row">

      <div class="col-12 my-5 px-4">
        <h2 class="fw-bold h-font">Lịch sử đặt phòng</h2>
        <div style="font-size: 14px;">
          <a href="{{ route('index') }}" class="text-secondary text-decoration-none">Trang chủ</a>
          <span class="text-secondary"> > </span>
          <a href="#" class="text-secondary text-decoration-none">Lịch sử đặt phòng</a>
        </div>
      </div>
      
      @foreach($bookings as $data)
        @php
            // Xử lý ngày tháng
            $date = date("d-m-Y", strtotime($data->datentime)); // Cần chắc chắn DB có cột datentime hoặc created_at
            $checkin = date("d-m-Y", strtotime($data->check_in));
            $checkout = date("d-m-Y", strtotime($data->check_out));

            $status_bg = "";
            $btn = "";

            if($data->booking_status == 'booked') {
                $status_bg = "bg-success";
                
                // Nếu đã check-in (arrival = 1) -> Cho phép đánh giá
                if($data->arrival == 1) {
                    if($data->rate_review == 0){
                        $btn = "<button type='button' onclick='review_room($data->booking_id, $data->room_id)' data-bs-toggle='modal' data-bs-target='#reviewModal' class='btn btn-dark btn-sm shadow-none ms-2'>Rate & Review</button>";
                    }
                } else {
                    // Chưa check-in -> Cho phép hủy
                    $btn = "<button onclick='cancel_booking($data->booking_id)' type='button' class='btn btn-danger btn-sm shadow-none'>Cancel</button>";
                }
            } 
            else if($data->booking_status == 'cancelled') {
                $status_bg = "bg-danger";
                if($data->refund == 0){
                    $btn = "<span class='badge bg-primary'>Đang chờ hoàn tiền!</span>";
                }
            } 
            else {
                $status_bg = "bg-warning";
            }
        @endphp

        <div class='col-md-4 px-4 mb-4'>
          <div class='bg-white p-3 rounded shadow-sm'>
            <h5 class='fw-bold'>{{ $data->room_name }}</h5>
            <p>{{ number_format($data->price) }} VND / đêm</p>
            <p>
              <b>Check in: </b> {{ $checkin }} <br>
              <b>Check out: </b> {{ $checkout }}
            </p>
            <p>
              <b>Thành tiền: </b> {{ number_format($data->price) }} VND <br>
              <b>Mã đơn: </b> {{ $data->order_id }} <br>
              <b>Ngày đặt: </b> {{ $date }}
            </p>
            <p>
              <span class='badge {{ $status_bg }}'>{{ $data->booking_status }}</span>
            </p>
            {!! $btn !!} {{-- Dùng {!! !!} để in HTML button --}}
          </div>
        </div>

      @endforeach

    </div>
  </div>

  <div class="modal fade" id="reviewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="review-form">
          <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center">
              <i class="bi bi-chat-square-heart-fill fs-3 me-2"></i> Rate & Review
            </h5>
            <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Rating</label>
              <select class="form-select shadow-none" name="rating">
                <option value="5">Tuyệt vời (5 sao)</option>
                <option value="4">Tốt (4 sao)</option>
                <option value="3">Bình thường (3 sao)</option>
                <option value="2">Tệ (2 sao)</option>
                <option value="1">Rất tệ (1 sao)</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label">Nhận xét</label>
              <textarea name="review" rows="3" required class="form-control shadow-none"></textarea>
            </div>
            
            <input type="hidden" name="booking_id">
            <input type="hidden" name="room_id">

            <div class="text-end">
              <button type="submit" class="btn custom-bg text-white shadow-none">Gửi đánh giá</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // 1. Hàm Hủy đặt phòng
    function cancel_booking(id)
    {
      if(confirm('Bạn có chắc muốn huỷ đặt phòng này?'))
      {        
        let data = new FormData();
        data.append('id', id);
        data.append('_token', '{{ csrf_token() }}'); // CSRF Laravel

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "{{ route('user.bookings.cancel') }}", true);

        xhr.onload = function(){
          let response = JSON.parse(this.responseText);
          if(response.status == 'success'){
            alert('success', 'Huỷ đặt phòng thành công!');
            setTimeout(() => window.location.reload(), 1000); // Load lại trang
          }
          else{
            alert('error', 'Huỷ đặt phòng thất bại!');
          }
        }
        xhr.send(data);
      }
    }

    // 2. Xử lý Đánh giá (Review)
    let review_form = document.getElementById('review-form');

    function review_room(bid, rid){
      review_form.elements['booking_id'].value = bid;
      review_form.elements['room_id'].value = rid;
    }

    review_form.addEventListener('submit', function(e){
      e.preventDefault();

      let data = new FormData(this);
      data.append('_token', '{{ csrf_token() }}');

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "{{ route('user.bookings.review') }}", true);

      xhr.onload = function()
      {
        let response = JSON.parse(this.responseText);
        
        if(response.status == 'success') {
          var myModal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
          myModal.hide();
          alert('success', 'Cảm ơn bạn đã đánh giá!');
          setTimeout(() => window.location.reload(), 1000);
        }
        else{
          var myModal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
          myModal.hide();
          alert('error', response.message || "Đánh giá thất bại!");
        }
      }

      xhr.send(data);
    })

    // Hiển thị thông báo session (nếu có redirect kèm message)
    @if(session('success'))
        alert('success', "{{ session('success') }}");
    @endif
  </script>

@endsection
@extends('layouts.admin') 

@section('title', 'Trang Quản Lý')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3>DASHBOARD</h3>
        @if(isset($is_shutdown) && $is_shutdown->shutdown)
            <h6 class="badge bg-danger py-2 px-3 rounded">Shutdown Mode is Active!</h6>
        @endif
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-4">
            <a href="{{ route('admin.new_bookings') }}" class="text-decoration-none">
                <div class="card text-center text-success p-3">
                    <h6>Lượt đặt phòng mới</h6>
                    <h1 class="mt-2 mb-0">{{ $new_bookings }}</h1>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-4">
            <a href="{{ route('admin.user_queries') }}" class="text-decoration-none">
                <div class="card text-center text-info p-3">
                    <h6>Số tin nhắn</h6>
                    <h1 class="mt-2 mb-0">{{ $unread_queries }}</h1>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-4">
            <a href="{{ route('admin.rate_reviews') }}" class="text-decoration-none">
                <div class="card text-center text-info p-3">
                    <h6>Lượt đánh giá</h6>
                    <h1 class="mt-2 mb-0">{{ $unread_reviews }}</h1> </div>
            </a>
        </div>
        <div class="col-md-3 mb-4">
            <a href="{{ route('admin.users') }}" class="text-decoration-none">
                <div class="card text-center text-warning p-3">
                    <h6>Người dùng</h6>
                    <h1 class="mt-2 mb-0">{{ $total_users }}</h1>
                </div>
            </a>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5>Booking Analytics</h5>
        <select class="form-select shadow-none bg-light w-auto" onchange="booking_analytics(this.value)">
            <option value="1">Past 30 Days</option>
            <option value="2">Past 90 Days</option>
            <option value="3">Past 1 Year</option>
            <option value="4">All time</option>
        </select>
    </div>
    
    <div class="row mb-3">
            <div class="col-md-3 mb-4">
            <div class="card text-center text-primary p-3">
                <h6>Total Bookings</h6>
                <h1 class="mt-2 mb-0" id="total_bookings">0</h1>
                <h4 class="mt-2 mb-0" id="total_amt">0 VND</h4>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center text-success p-3">
                <h6>Active Bookings</h6>
                <h1 class="mt-2 mb-0" id="active_bookings">0</h1>
                <h4 class="mt-2 mb-0" id="active_amt">0 VND</h4>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center text-danger p-3">
                <h6>Cancelled Bookings</h6>
                <h1 class="mt-2 mb-0" id="cancelled_bookings">0</h1>
                <h4 class="mt-2 mb-0" id="cancelled_amt">0 VND</h4>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endsection
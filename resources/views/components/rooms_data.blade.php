{{-- File: resources/views/components/rooms_data.blade.php --}}

@if($rooms->count() > 0)
    @foreach($rooms as $room)
        <div class="card mb-4 border-0 shadow">
            <div class="row g-0 p-3 align-items-center">
                
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                    <img src="{{ asset('images/rooms/' . $room->thumbnail) }}" class="img-fluid rounded">
                </div>

                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                    <h5 class="mb-3">{{ $room->name }}</h5>
                    
                    <div class="features mb-3">
                        <h6 class="mb-1">Không gian</h6>
                        @foreach($room->features as $fea)
                            <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                {{ $fea->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="facilities mb-3">
                        <h6 class="mb-1">Tiện ích</h6>
                        @foreach($room->facilities as $fac)
                            <span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                {{ $fac->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="guests">
                        <h6 class="mb-1">Khách</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            {{ $room->adult }} Người lớn
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            {{ $room->children }} Trẻ em
                        </span>
                    </div>
                </div>

                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <h6 class="mb-4">{{ number_format($room->price) }} VND<br>mỗi đêm</h6>
                    
                    @auth
                        <a href="{{ route('room.confirm', $room->id) }}" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Đặt ngay</a>
                    @else
                        <button onclick="checkLoginToBook(0, {{ $room->id }})" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Đặt ngay</button>
                    @endauth

                    <a href="{{ route('room.detail', $room->id) }}" class="btn btn-sm w-100 btn-outline-dark shadow-none">Chi tiết</a>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="alert alert-warning text-center" role="alert">
        Không tìm thấy phòng nào phù hợp!
    </div>
@endif
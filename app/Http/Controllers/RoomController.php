<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Facility;

class RoomController extends Controller
{
    // 1. Hiển thị trang chính
    public function index()
    {
        // Lấy danh sách tiện ích để hiển thị ở Sidebar
        $facilities = Facility::all();
        return view('rooms', compact('facilities'));
    }

    // 2. Xử lý AJAX Filter
    public function fetch(Request $request)
    {
        // Giải mã dữ liệu JSON từ Javascript gửi lên
        $chk_avail = json_decode($request->get('chk_avail'));
        $guests = json_decode($request->get('guests'));
        $facility_list = json_decode($request->get('facility_list'));

        // Bắt đầu Query
        $query = Room::where('status', 1)->where('removed', 0);

        // --- Lọc theo Số lượng khách ---
        if (!empty($guests->adults) && $guests->adults > 0) {
            $query->where('adult', '>=', $guests->adults);
        }
        if (!empty($guests->children) && $guests->children > 0) {
            $query->where('children', '>=', $guests->children);
        }

        // --- Lọc theo Tiện ích (Facilities) ---
        if (!empty($facility_list->facilities)) {
            // Lấy các ID tiện ích user tích chọn
            $selected_ids = $facility_list->facilities;
            
            // Dùng whereHas để lọc phòng có chứa các tiện ích này
            $query->whereHas('facilities', function($q) use ($selected_ids){
                $q->whereIn('facilities.id', $selected_ids);
            });
        }

        // --- Lọc theo Ngày (Check Availability) ---
        // Phần này phức tạp cần check bảng bookings. 
        // Tạm thời mình để logic cơ bản, bạn cần bổ sung logic check trùng ngày booking sau.
        // if (!empty($chk_avail->checkin) && !empty($chk_avail->checkout)) { ... }

        $rooms = $query->orderBy('id', 'desc')->get();

        // Trả về Partial View (HTML danh sách phòng)
        return view('components.rooms_data', compact('rooms'))->render();
    }
}
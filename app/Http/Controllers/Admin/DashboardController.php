<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\BookingOrder;
use App\Models\UserQuery;
use App\Models\RatingReview;
use App\Models\UserCred;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Shutdown status
        $is_shutdown = Setting::select('shutdown')->first();

        // 2. Booking Counts (Chuyển từ câu lệnh SQL COUNT CASE WHEN)
        $new_bookings = BookingOrder::where('booking_status', 'booked')
                        ->where('arrival', 0)->count();
        
        $refund_bookings = BookingOrder::where('booking_status', 'cancelled')
                        ->where('refund', 0)->count();

        // 3. Unread Queries & Reviews
        $unread_queries = UserQuery::where('seen', 0)->count();
        $unread_reviews = RatingReview::where('seen', 0)->count();

        // 4. User Stats
        $total_users = UserCred::count();
        $active_users = UserCred::where('status', 1)->count();
        $inactive_users = UserCred::where('status', 0)->count();
        $unverified_users = UserCred::where('is_verified', 0)->count();

        return view('admin.dashboard', compact(
            'is_shutdown', 
            'new_bookings', 
            'refund_bookings', 
            'unread_queries', 
            'unread_reviews', 
            'total_users', 
            'active_users', 
            'inactive_users', 
            'unverified_users'
        ));
    }

    // Hàm xử lý Ajax cho Analytics (Thay thế file ajax/dashboard.php)
    public function analytics(Request $request)
    {
        $period = $request->period;
        // ... Viết logic xử lý lọc theo thời gian ở đây ...
        
        // Ví dụ trả về JSON
        $data = [
            'total_bookings' => 100, // Thay bằng logic query thực tế
            'total_amt' => 5000000,
            // ... các trường khác
        ];
        
        return response()->json($data);
    }

    // 1. Hàm trả về Giao diện
    public function new_bookings() {
        return view('admin.new_bookings');
    }

    // 2. Hàm xử lý Logic Ajax
    public function new_bookings_ajax(Request $request) {
        
        // --- ACTION: LẤY DANH SÁCH & TÌM KIẾM ---
        if ($request->action == 'get_bookings') {
            
            $search = $request->search;

            // Query nối bảng giống file cũ
            $query = DB::table('booking_order as bo')
                ->join('booking_details as bd', 'bo.booking_id', '=', 'bd.booking_id')
                ->where('bo.booking_status', 'booked')
                ->where('bo.arrival', 0) // Chỉ lấy người chưa đến
                ->select('bo.*', 'bd.*');

            // Logic tìm kiếm
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('bo.order_id', 'LIKE', "%$search%")
                      ->orWhere('bd.phonenum', 'LIKE', "%$search%")
                      ->orWhere('bd.user_name', 'LIKE', "%$search%");
                });
            }

            $bookings = $query->orderBy('bo.booking_id', 'asc')->get();

            // Nếu không có dữ liệu
            if ($bookings->isEmpty()) {
                return "<tr><td colspan='5' class='text-center fw-bold'>No Data Found!</td></tr>";
            }

            // Trả về View con (Partial View) chứa các thẻ <tr>
            return view('admin.partials.new_bookings_rows', compact('bookings'))->render();
        }

        // --- ACTION: GÁN SỐ PHÒNG (ASSIGN ROOM) ---
        if ($request->action == 'assign_room') {
            $booking_id = $request->booking_id;
            $room_no = $request->room_no;

            // Update bảng order: đánh dấu đã đến (arrival=1)
            $u1 = DB::table('booking_order')
                ->where('booking_id', $booking_id)
                ->update(['arrival' => 1, 'rate_review' => 0]);

            // Update bảng details: điền số phòng
            $u2 = DB::table('booking_details')
                ->where('booking_id', $booking_id)
                ->update(['room_no' => $room_no]);

            // Trả về 1 nếu thành công
            return 1;
        }

        // --- ACTION: HỦY ĐẶT PHÒNG ---
        if ($request->action == 'cancel_booking') {
            $booking_id = $request->booking_id;

            $res = DB::table('booking_order')
                ->where('booking_id', $booking_id)
                ->update(['booking_status' => 'cancelled', 'refund' => 0]);

            return ($res) ? 1 : 0;
        }
    }
}
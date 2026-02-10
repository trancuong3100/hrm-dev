<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\BookingOrder;
use App\Models\BookingDetail;
use App\Models\RatingReview;
use Carbon\Carbon;

class BookingController extends Controller
{
    // 1. Hiển thị trang xác nhận đặt phòng
    public function confirm($id)
    {
        // Lấy thông tin phòng
        $room = Room::where('id', $id)->where('status', 1)->where('removed', 0)->first();
        
        if (!$room) {
            return redirect()->route('rooms');
        }

        // Lưu tạm thông tin cơ bản vào session
        session()->put('room', [
            "id" => $room->id,
            "name" => $room->name,
            "price" => $room->price,
            "payment" => null,
            "available" => false,
            "check_in" => null,  // Khởi tạo rỗng
            "check_out" => null, // Khởi tạo rỗng
        ]);

        $user = Auth::user();

        return view('confirm_booking', compact('room', 'user'));
    }

    // 2. Xử lý AJAX: Kiểm tra ngày, Tính tiền & LƯU NGÀY VÀO SESSION
    public function checkAvailability(Request $request)
    {
        $checkin = Carbon::parse($request->check_in);
        $checkout = Carbon::parse($request->check_out);
        $today = Carbon::now()->startOfDay();

        // Validate ngày tháng
        if ($checkin->eq($checkout)) {
            return response()->json(['status' => 'check_in_out_equal']);
        }
        if ($checkout->lt($checkin)) {
            return response()->json(['status' => 'check_out_earlier']);
        }
        if ($checkin->lt($today)) {
            return response()->json(['status' => 'check_in_earlier']);
        }

        // --- Kiểm tra trùng phòng trong Database ---
        // Logic: Tìm xem có đơn nào đang booked mà khoảng thời gian bị trùng không
        $is_booked = BookingOrder::where('room_id', session('room')['id'])
            ->where('booking_status', 'booked')
            ->where(function ($query) use ($checkin, $checkout) {
                $query->whereBetween('check_in', [$checkin, $checkout])
                    ->orWhereBetween('check_out', [$checkin, $checkout])
                    ->orWhere(function ($q) use ($checkin, $checkout) {
                        $q->where('check_in', '<=', $checkin)
                            ->where('check_out', '>=', $checkout);
                    });
            })->exists();

        if ($is_booked) {
            return response()->json(['status' => 'unavailable']);
        }

        // Tính toán tiền
        $days = $checkin->diffInDays($checkout);
        $payment = $days * session('room')['price'];

        // CẬP NHẬT SESSION: Lưu tiền và NGÀY THÁNG luôn
        $roomSession = session('room');
        $roomSession['payment'] = $payment;
        $roomSession['available'] = true;
        $roomSession['check_in'] = $request->check_in;   // <--- Quan trọng: Lưu ngày vào Session
        $roomSession['check_out'] = $request->check_out; // <--- Quan trọng: Lưu ngày vào Session
        session()->put('room', $roomSession);

        return response()->json([
            'status' => 'available',
            'days' => $days,
            'payment' => number_format($payment)
        ]);
    }

    // 3. Xử lý Thanh toán & Lưu Database
    public function payNow(Request $request)
    {

    dd(session('room'));
        // Kiểm tra session
        if (!session()->has('room')) {
            return redirect()->route('rooms');
        }

        $room = session('room'); // Lấy dữ liệu từ session

        // Kiểm tra xem đã chọn ngày chưa (dựa vào biến session ta lưu ở bước trên)
        if (empty($room['check_in']) || empty($room['check_out']) || $room['available'] == false) {
            return redirect()->back()->with('error', 'Vui lòng chọn ngày và kiểm tra tình trạng phòng trước!');
        }

        $user_id = Auth::id();
        
        // Tạo Order ID ngẫu nhiên
        $order_id = 'ORD_' . $user_id . random_int(11111, 9999999);
        
        DB::beginTransaction();

        try {
            // A. Insert vào bảng booking_order
            // Lấy ngày check_in/out từ SESSION ($room), KHÔNG lấy từ $request
            $booking = BookingOrder::create([
                'user_id' => $user_id,
                'room_id' => $room['id'],
                'check_in' => $room['check_in'],   // Lấy từ Session
                'check_out' => $room['check_out'], // Lấy từ Session
                'order_id' => $order_id,
                'booking_status' => 'booked',
                'trans_amt' => 0, // Số tiền đã thanh toán (nếu có cổng thanh toán online)
            ]);

            // B. Insert vào bảng booking_details
            BookingDetail::create([
                'booking_id' => $booking->booking_id, // ID tự sinh của bảng order
                'room_name' => $room['name'],
                'price' => $room['price'],
                'total_pay' => $room['payment'],
                'user_name' => $request->name,       // Thông tin người dùng nhập form
                'phonenum' => $request->phonenum,
                'address' => $request->address,
            ]);

            DB::commit();
            
            // Xóa session sau khi thành công
            session()->forget('room');

            return redirect()->route('user.bookings')->with('success', 'Đặt phòng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    // 4. Danh sách đặt phòng của User
    public function bookings()
    {
        $user_id = Auth::id();

        $bookings = BookingOrder::join('booking_details', 'booking_order.booking_id', '=', 'booking_details.booking_id')
            ->where('booking_order.user_id', $user_id)
            ->orderBy('booking_order.booking_id', 'desc')
            ->select('booking_order.*', 'booking_details.room_name', 'booking_details.price', 'booking_details.total_pay') 
            ->get();

        return view('bookings', compact('bookings'));
    }

    // 5. Hủy đặt phòng
    public function cancelBooking(Request $request)
    {
        $user_id = Auth::id();
        $booking_id = $request->id;

        $affected = BookingOrder::where('booking_id', $booking_id)
            ->where('user_id', $user_id)
            ->where('booking_status', 'booked')
            ->update(['booking_status' => 'cancelled', 'refund' => 0]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error']);
    }

    // 6. Đánh giá phòng
    public function reviewRoom(Request $request)
    {
        $user_id = Auth::id();

        // Kiểm tra xem đã đánh giá chưa
        $exists = RatingReview::where('booking_id', $request->booking_id)->exists();
        if ($exists) {
            return response()->json(['status' => 'error', 'message' => 'Bạn đã đánh giá đơn này rồi!']);
        }

        // Tạo đánh giá mới
        $review = new RatingReview();
        $review->booking_id = $request->booking_id;
        $review->room_id = $request->room_id;
        $review->user_id = $user_id;
        $review->rating = $request->rating;
        $review->review = $request->review;
        $review->seen = 0;
        $review->save();

        // Cập nhật trạng thái đã đánh giá trong bảng order
        BookingOrder::where('booking_id', $request->booking_id)->update(['rate_review' => 1]);

        return response()->json(['status' => 'success']);
    }
}
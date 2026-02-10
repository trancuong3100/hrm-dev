<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carousel;
use App\Models\Room;
use App\Models\Facility;
use App\Models\RatingReview;
use App\Models\ContactDetail; // Giả sử bạn có bảng contact_details
use App\Models\TeamDetail;
use App\Models\UserQuery;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Lấy dữ liệu Carousel
        $carousels = Carousel::all();

        // 2. Lấy dữ liệu cho Form tìm kiếm (Max adult, children)
        $max_adult = Room::where('status', 1)->where('removed', 0)->max('adult');
        $max_children = Room::where('status', 1)->where('removed', 0)->max('children');

        // 3. Lấy 3 phòng mới nhất (Kèm theo ảnh, features, facilities để không phải query lặp)
        $rooms = Room::where('status', 1)
            ->where('removed', 0)
            ->orderBy('id', 'desc')
            ->with(['features', 'facilities', 'images']) // Eager loading
            ->take(3)
            ->get();

        // 4. Lấy 5 tiện ích (Facilities)
        $facilities = Facility::orderBy('id', 'desc')->take(5)->get();

        // 5. Lấy đánh giá (Testimonials)
        $reviews = RatingReview::with(['user', 'room']) // Cần define quan hệ trong Model RatingReview
            ->orderBy('sr_no', 'desc')
            ->take(6)
            ->get();

        // 6. Lấy thông tin liên hệ
        $contact = ContactDetail::first();

        // Trả về View cùng toàn bộ dữ liệu trên
        return view('index', compact(
            'carousels',
            'max_adult',
            'max_children',
            'rooms',
            'facilities',
            'reviews',
            'contact'
        ));
    }

    public function detail($id)
    {
        // Tìm phòng theo ID (kèm điều kiện đang hoạt động)
        $room = Room::where('id', $id)->where('status', 1)->where('removed', 0)
            ->with(['images', 'features', 'facilities', 'ratings.user']) // Eager Load các bảng liên quan
            ->first();

        // Nếu không tìm thấy phòng thì đá về trang danh sách
        if (!$room) {
            return redirect()->route('rooms');
        }

        return view('room_details', compact('room'));
    }
    // Nhớ use App\Models\Facility; ở đầu file nhé

    public function facilities()
    {
        // Lấy tất cả tiện ích, sắp xếp mới nhất lên đầu (tùy bạn chọn)
        $facilities = Facility::orderBy('id', 'desc')->get();

        // Trả về view và truyền biến $facilities sang
        return view('facilities', compact('facilities'));
    }

    public function contact()
    {
        return view('contact');
    }

    // 2. Xử lý lưu tin nhắn
    public function sendContact(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Lưu vào CSDL
        try {
            UserQuery::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
                'seen' => 0 // Mặc định là chưa xem
            ]);

            // Trả về thông báo thành công
            return redirect()->back()->with('success', 'Email đã được gửi đi! Chúng tôi sẽ phản hồi sớm.');
        } catch (\Exception $e) {
            // Trả về thông báo lỗi
            return redirect()->back()->with('error', 'Hệ thống đang bảo trì! Vui lòng thử lại sau.');
        }
    }
    public function about()
    {
        // Lấy danh sách thành viên
        $teams = TeamDetail::all();
        return view('about', compact('teams'));
    }
}

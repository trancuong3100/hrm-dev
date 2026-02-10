<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdminAuthController;

// 1. Trang chủ (Đổi tên thành 'home' để khớp với menu)
Route::get('/', [HomeController::class, 'index'])->name('index');

// 2. Các trang thông tin chung
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
Route::get('/room/{id}', [HomeController::class, 'detail'])->name('room.detail'); // Chi tiết phòng
Route::get('/rooms/fetch', [RoomController::class, 'fetch'])->name('rooms.fetch'); // Ajax lọc phòng
Route::get('/facilities', [HomeController::class, 'facilities'])->name('facilities');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact/send', [HomeController::class, 'sendContact'])->name('contact.send');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// 3. Nhóm Auth (Đăng ký, Đăng nhập, Đăng xuất)
// Prefix 'user' => đường dẫn sẽ là /user/login, /user/register...
// As 'user.' => tên route sẽ là user.login, user.register...
Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
    
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Các route cần đăng nhập mới xem được (Profile)
    Route::middleware(['auth'])->group(function () {
        // Hiển thị hồ sơ
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        
        // Cập nhật thông tin
        Route::post('/profile/update-info', [AuthController::class, 'updateInfo'])->name('profile.update_info');
        Route::post('/profile/update-picture', [AuthController::class, 'updatePicture'])->name('profile.update_picture');
        Route::post('/profile/update-password', [AuthController::class, 'updatePassword'])->name('profile.update_password');
    });
});

// 4. Nhóm Booking (Đặt phòng, Thanh toán, Lịch sử)
// Yêu cầu phải đăng nhập (auth middleware)
Route::middleware(['auth'])->group(function () {
    
    // Xác nhận đặt phòng
    Route::get('/confirm-booking/{id}', [BookingController::class, 'confirm'])->name('room.confirm');

    // Ajax kiểm tra phòng trống
    Route::post('/booking/check-availability', [BookingController::class, 'checkAvailability'])->name('booking.check_availability');
    
    // Xử lý thanh toán
    Route::post('/booking/pay-now', [BookingController::class, 'payNow'])->name('booking.pay_now');
    
    // --- QUAN TRỌNG: Lịch sử đặt phòng (Dùng BookingController) ---
    // Route này phải dùng BookingController vì nó mới có code lấy dữ liệu $bookings
    Route::get('/bookings', [BookingController::class, 'bookings'])->name('user.bookings');
    
    // Hủy đặt phòng
    Route::post('/bookings/cancel', [BookingController::class, 'cancelBooking'])->name('user.bookings.cancel');
    
    // Gửi đánh giá
    Route::post('/bookings/review', [BookingController::class, 'reviewRoom'])->name('user.bookings.review');
});

// Nhóm Route cho khách (Chưa đăng nhập)
Route::prefix('admin')->group(function() {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

// Nhóm route cho Admin, thêm middleware auth nếu cần
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('admin.dashboard.analytics');

    Route::get('/new-bookings', [DashboardController::class, 'new_bookings'])
        ->name('admin.new_bookings');

    // 2. Xử lý các hành động Ajax (Tìm kiếm, Gán phòng, Hủy)
    Route::post('/new-bookings/ajax', [DashboardController::class, 'new_bookings_ajax'])
        ->name('admin.new_bookings.ajax');

    // 3. Refund Bookings
    Route::get('/refund-bookings', [DashboardController::class, 'refund_bookings'])->name('admin.refund_bookings');

    // 4. Users
    Route::get('/users', [DashboardController::class, 'users'])->name('admin.users');

    // 5. User Queries
    Route::get('/user-queries', [DashboardController::class, 'user_queries'])->name('admin.user_queries');

    // 6. Rate & Reviews
    Route::get('/rate-reviews', [DashboardController::class, 'rate_reviews'])->name('admin.rate_reviews');

    // 7. Rooms
    Route::get('/rooms', [DashboardController::class, 'rooms'])->name('admin.rooms');
    
    // 8. Carousel & Settings (Dựa trên file bạn gửi)
    Route::get('/settings', [DashboardController::class, 'settings'])->name('admin.settings');
});
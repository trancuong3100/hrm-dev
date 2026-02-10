<?php

namespace App\Providers;

use App\Models\ContactDetail;
use Illuminate\Support\Facades\View;    // <--- QUAN TRỌNG: Không có dòng này là lỗi
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // //
        try {
            // Kiểm tra xem bảng 'settings' có tồn tại chưa để tránh lỗi khi chạy migration
            if (Schema::hasTable('settings')) {
                $settings = Setting::first();
            } else {
                $settings = null;
            }

            // Nếu không lấy được dữ liệu (do chưa có bảng hoặc bảng rỗng), tạo dữ liệu ảo để web không sập
            if (!$settings) {
                $settings = new \stdClass();
                $settings->site_title = 'VietChill Hotel (Chưa có DB)';
                $settings->site_about = 'Mô tả mặc định khi chưa kết nối Database';
            }
            
            // Chia sẻ biến toàn cục
            View::share('settings_r', $settings);

        } catch (\Exception $e) {
            // Trường hợp lỗi kết nối DB, vẫn chia sẻ biến rỗng để không lỗi View
            $fallback = new \stdClass();
            $fallback->site_title = 'Error DB';
            $fallback->site_about = 'Lỗi kết nối';
            View::share('settings_r', $fallback);
        }

        // 2. Chia sẻ biến $contact_r (Thông tin liên hệ - footer hay dùng)
        try {
             if (Schema::hasTable('contact_details')) { // Kiểm tra tên bảng contact_details hoặc settings_contact tùy DB của bạn
                 $contact = ContactDetail::first();
             } else {
                 $contact = null;
             }

             if (!$contact) {
                 $contact = new \stdClass();
                 $contact->fb = '#'; $contact->insta = '#'; $contact->tw = '#'; $contact->iframe = ''; 
                 $contact->pn1 = '000000000';
             }
             View::share('contact_r', $contact);

        } catch (\Exception $e) {
             // Fallback
        }
    }
}

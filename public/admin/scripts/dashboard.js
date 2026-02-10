/**
 * Lưu ý: Để file này hoạt động, bạn phải khai báo 2 biến global
 * là 'analyticsUrl' và 'csrfToken' trong file Blade (View) trước khi nhúng file js này.
 */

function booking_analytics(period = 1) {
    let xhr = new XMLHttpRequest();
    
    // Sử dụng biến global analyticsUrl được định nghĩa từ Blade
    if (typeof analyticsUrl === 'undefined') {
        console.error('Chưa định nghĩa biến analyticsUrl trong View!');
        return;
    }

    xhr.open("POST", analyticsUrl, true);
    
    // Header bắt buộc để gửi Form data
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    // Header bắt buộc để Laravel chấp nhận Request (Bảo mật CSRF)
    if (typeof csrfToken !== 'undefined') {
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    }

    xhr.onload = function() {
        if (this.status == 200) {
            try {
                let data = JSON.parse(this.responseText);
                
                // Cập nhật giao diện
                document.getElementById('total_bookings').textContent = data.total_bookings;
                document.getElementById('total_amt').textContent = data.total_amt + ' VND';

                document.getElementById('active_bookings').textContent = data.active_bookings;
                document.getElementById('active_amt').textContent = data.active_amt + ' VND';

                document.getElementById('cancelled_bookings').textContent = data.cancelled_bookings;
                document.getElementById('cancelled_amt').textContent = data.cancelled_amt + ' VND';
            } catch (e) {
                console.error('Lỗi phân tích dữ liệu JSON:', e);
            }
        } else {
            console.error('Lỗi kết nối đến Server:', this.statusText);
        }
    }

    // Gửi kèm tham số type để Controller phân biệt
    xhr.send('type=booking_analytics&period=' + period);
}

function user_analytics(period = 1) {
    let xhr = new XMLHttpRequest();
    
    if (typeof analyticsUrl === 'undefined') {
        console.error('Chưa định nghĩa biến analyticsUrl trong View!');
        return;
    }

    xhr.open("POST", analyticsUrl, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    if (typeof csrfToken !== 'undefined') {
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    }

    xhr.onload = function() {
        if (this.status == 200) {
            try {
                let data = JSON.parse(this.responseText);

                // Cập nhật giao diện
                document.getElementById('total_new_reg').textContent = data.total_new_reg;
                document.getElementById('total_queries').textContent = data.total_queries;
                document.getElementById('total_reviews').textContent = data.total_reviews;
            } catch (e) {
                console.error('Lỗi phân tích dữ liệu JSON:', e);
            }
        } else {
            console.error('Lỗi kết nối đến Server:', this.statusText);
        }
    }

    xhr.send('type=user_analytics&period=' + period);
}

window.onload = function() {
    booking_analytics();
    user_analytics();
}
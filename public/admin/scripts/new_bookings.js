// 1. Hàm lấy danh sách đặt phòng
function get_bookings(search = '') {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", bookingAjaxUrl, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken); // Bắt buộc có dòng này

    xhr.onload = function() {
        if (this.status == 200) {
            document.getElementById('table-data').innerHTML = this.responseText;
        }
    }
    xhr.send('action=get_bookings&search=' + search);
}

// 2. Khi nhấn nút "Assign Room" trên bảng -> Đưa ID vào Modal
function assign_room(id) {
    let form = document.getElementById('assign_room_form');
    form.elements['booking_id'].value = id;
}

// 3. Xử lý Submit Form Gán phòng
let assign_room_form = document.getElementById('assign_room_form');
assign_room_form.addEventListener('submit', function(e) {
    e.preventDefault();

    let data = new FormData();
    data.append('booking_id', assign_room_form.elements['booking_id'].value);
    data.append('room_no', assign_room_form.elements['room_no'].value);
    data.append('action', 'assign_room');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", bookingAjaxUrl, true);
    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

    xhr.onload = function() {
        if (this.responseText == 1) {
            var myModal = bootstrap.Modal.getInstance(document.getElementById('assign-room'));
            myModal.hide();
            assign_room_form.reset();
            get_bookings(); // Tải lại bảng
            alert('Room Assigned Successfully!'); // Bạn có thể dùng hàm alert custom của bạn
        } else {
            alert('Server Error!');
        }
    }
    xhr.send(data);
});

// 4. Xử lý Hủy đặt phòng
function cancel_booking(id) {
    if (confirm("Are you sure you want to cancel this booking?")) {
        let data = new FormData();
        data.append('booking_id', id);
        data.append('action', 'cancel_booking');

        let xhr = new XMLHttpRequest();
        xhr.open("POST", bookingAjaxUrl, true);
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        xhr.onload = function() {
            if (this.responseText == 1) {
                get_bookings();
                alert('Booking Cancelled!');
            } else {
                alert('Server Error!');
            }
        }
        xhr.send(data);
    }
}

// Chạy hàm khi tải trang
window.onload = function() {
    get_bookings();
}
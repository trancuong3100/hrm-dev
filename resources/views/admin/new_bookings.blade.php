@extends('layouts.admin') 
@section('title', 'Quản lý đặt phòng mới')

@section('content')
    <h3 class="mb-4">LƯỢT ĐẶT PHÒNG MỚI</h3>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="text-end mb-4">
                <input type="text" oninput="get_bookings(this.value)" class="form-control shadow-none w-25 ms-auto" placeholder="Type to search...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover border" style="min-width: 1200px;">
                    <thead class="bg-dark text-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">User Details</th>
                            <th scope="col">Room Details</th>
                            <th scope="col">Bookings Details</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody id="table-data">
                        </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="assign-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
        <div class="modal-dialog">
            <form id="assign_room_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Room</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Room Number</label>
                            <input type="text" name="room_no" class="form-control shadow-none" required>
                        </div>
                        <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                            Note: Assign Room Number only when user has been arrived!
                        </span>
                        <input type="hidden" name="booking_id">
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                        <button type="submit" class="btn custom-bg text-white shadow-none">ASSIGN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Truyền Route Laravel vào biến JS
        const bookingAjaxUrl = "{{ route('admin.new_bookings.ajax') }}";
        const csrfToken = "{{ csrf_token() }}";
    </script>
    <script src="{{ asset('js/new_bookings.js') }}"></script>
@endsection
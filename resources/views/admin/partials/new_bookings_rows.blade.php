@php $i = 1; @endphp

@foreach($bookings as $data)
    <tr>
        <td>{{ $i++ }}</td>
        <td>
            <span class='badge bg-primary'>Order ID: {{ $data->order_id }}</span>
            <br>
            <b>Name:</b> {{ $data->user_name }} <br>
            <b>Phone:</b> {{ $data->phonenum }}
        </td>
        <td>
            <b>Room:</b> {{ $data->room_name }} <br>
            <b>Price:</b> {{ number_format($data->price) }} VND
        </td>
        <td>
            <b>Check-in:</b> {{ date("d-m-Y", strtotime($data->check_in)) }} <br>
            <b>Check-out:</b> {{ date("d-m-Y", strtotime($data->check_out)) }} <br>
            <b>Paid:</b> {{ number_format($data->trans_amt) }} VND <br>
            <b>Date:</b> {{ date("d-m-Y", strtotime($data->datentime)) }}
        </td>
        <td>
            <button type='button' onclick='assign_room({{ $data->booking_id }})' class='btn text-white btn-sm fw-bold custom-bg shadow-none' data-bs-toggle='modal' data-bs-target='#assign-room'>
                <i class='bi bi-check2-square'></i> Assign Room
            </button>
            <br>
            <button type='button' onclick='cancel_booking({{ $data->booking_id }})' class='mt-2 btn btn-outline-danger btn-sm fw-bold shadow-none'>
                <i class='bi bi-trash'></i> Cancel Booking
            </button>
        </td>
    </tr>
@endforeach
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;
use App\Models\ServiceBooking;

class BookingServiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = ServiceBooking::with(['vehicle', 'service'])
            ->where('user_id', $user->id)
            ->get();
        return ApiResponse::onlyEntity($data);
    }

    public function add(Request $request)
    {
        try{
            $request->validate([
                'vehicle_id' => 'required|integer|exists:vehicles,id',
                'booking_date' => 'required|date|after_or_equal:today',
                'booking_time' => 'required|date_format:H:i',
                'service_id' => 'required|integer|exists:service_lists,id',
                'notes' => 'nullable|string',
            ]);

            $user = Auth::user();

            $booking = new ServiceBooking;
            $booking->user_id = $user->id;
            $booking->vehicle_id = $request->vehicle_id;
            $booking->service_id = $request->service_id;
            $booking->booking_date = $request->booking_date;
            $booking->booking_time = $request->booking_time;
            $booking->notes = $request->notes;
            $booking->status = 'pending'; // default status
            $booking->flag = 'non-priority'; // default flag
            $booking->save();

            return ApiResponse::onlyEntity($booking);
        }catch(\Exception $e){
            return ApiResponse::failed($e->getMessage());
        }
    }

    public function read(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|integer|exists:service_bookings,id'
            ]);

            $user = Auth::user();
            $data = ServiceBooking::with(['vehicle', 'service'])
                ->where('user_id', $user->id)
                ->where('id', $request->id)
                ->first();

            if (!$data) {
                return ApiResponse::failed('Booking not found');
            }

            return ApiResponse::onlyEntity($data);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function edit(Request $request)
    {
        // check id and validate user
        $data = ServiceBooking::where('id', $request->id)
            ->where('user_id', Auth::user()->id)
            ->first();

        if (!$data) {
            return ApiResponse::failed('Booking not found');
        }

        // check status if pending or cancelled
        if ($data->status != 'pending' || $data->status != 'cancelled') {
            return ApiResponse::failed('Only pending bookings can be edited');
        }

        // transaction
        try {
            $request->validate([
                'vehicle_id' => 'required|integer|exists:vehicles,id',
                'booking_date' => 'required|date|after_or_equal:today',
                'booking_time' => 'required|date_format:H:i',
                'service_id' => 'required|integer|exists:service_lists,id',
                'notes' => 'nullable|string',
            ]);

            $data->vehicle_id = $request->vehicle_id;
            $data->service_id = $request->service_id;
            $data->booking_date = $request->booking_date;
            $data->booking_time = $request->booking_time;
            $data->notes = $request->notes;
            $data->save();

            return ApiResponse::success($data);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    // cancel booking
    public function cancelBooking(Request $request)
    {
        // check id and validate user
        $data = ServiceBooking::where('id', $request->id)
            ->where('user_id', Auth::user()->id)
            ->first();

        if (!$data) {
            return ApiResponse::failed('Booking not found');
        }

        // check status
        if ($data->status != 'pending') {
            return ApiResponse::failed('Only pending bookings can be cancelled');
        }

        // transaction
        try {
            $data->status = 'cancelled';
            $data->save();

            return ApiResponse::success($data);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}

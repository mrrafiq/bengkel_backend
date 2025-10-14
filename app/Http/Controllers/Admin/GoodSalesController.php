<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\GoodSales;
use App\Helpers\ApiResponse;

class GoodSalesController extends Controller
{
    public function index(Request $request)
    {
        // search by user_id
        $query = GoodSales::with(['good', 'user']);
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        // search by good_id
        if ($request->has('good_id')) {
            $query->where('good_id', $request->good_id);
        }
        // search by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }
        $data = $query->get();
        return ApiResponse::onlyEntity($data);
    }

    public function read(Request $request)
    {
        // search by user_id
        $data = GoodSales::with(['good', 'user'])
                ->where('id', $request->id)
                ->first();
        
        return ApiResponse::onlyEntity($data);
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'nullable|integer|exists:users,id',
                'quantity' => 'required|integer|min:1',
                'total' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);

            // Generate unique invoice number
            $invoice = 'INV-' . strtoupper(uniqid());

            $sale = new GoodSales;
            $sale->invoice = $invoice;
            $sale->user_id = $request->user_id;
            $sale->quantity = $request->quantity;
            $sale->total = $request->total;
            $sale->notes = $request->notes;
            $sale->save();

            return ApiResponse::onlyEntity($sale);
        } catch (\Exception $e) {
            return ApiResponse::failed($e->getMessage());
        }
    }

    // this function is to adjust data entry, not status
    public function edit(Request $request)
    {
        // get data
        $data = GoodSales::where('id', $request->id)->first();

        if (!$data) {
            return ApiResponse::failed('Data not found!');
        }

        // check status if success or cancelled or failed
        if(in_array($request->status,array('success', 'cancelled', 'failed'))){
            return ApiResponse::failed('You cannot edit this data!');
        }

        try {
            $request->validate([
                'good_id' => 'required|integer|exists:goods,id',
                'user_id' => 'nullable|integer|exists:users,id',
                'quantity' => 'required|integer|min:1',
                'total' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);
            $data->good_id = $request->good_id;
            $data->user_id = $request->user_id;
            $data->quantity = $request->quantity;
            $data->total = $request->total;
            $data->notes = $request->notes;
            $data->save();
        } catch (\Exception $e) {
            return ApiResponse::failed($e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer\Vehicles;
use App\Helpers\ApiResponse;

class VehicleController extends Controller
{
    // list vehicle
    public function index()
    {
        $user = Auth::user();
        $data = Vehicles::where('user_id', $user->id)->get();

        return ApiResponse::onlyEntity($data);
    }

    // detail vehicle
    public function read(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:vehicles,id'
        ]);

        $user = Auth::user();
        $data = Vehicles::where('user_id', $user->id)->where('id', $request->id)->first();

        return ApiResponse::onlyEntity($data);
    }

    // register vehicle
    public function add(Request $request)
    {
        try {
            $request->validate([
                'license_plate' => 'required|string|unique:vehicles,license_plate',
                'brand' => 'required|string',
                'type' => 'required|string',
                'year' => 'required|digits:4|integer|min:1900|max:' . (date('Y')),
                'color' => 'required|string',
                'engine_number' => 'nullable|string',
                'chassis_number' => 'nullable|string',
            ]);

            $user = Auth::user();

            $vehicle = new Vehicles;
            $vehicle->user_id = $user->id;
            $vehicle->license_plate = $request->license_plate;
            $vehicle->brand = $request->brand;
            $vehicle->type = $request->type;
            $vehicle->year = $request->year;
            $vehicle->color = $request->color;
            $vehicle->engine_number = $request->engine_number;
            $vehicle->chassis_number = $request->chassis_number;
            $vehicle->save();

            return ApiResponse::success($vehicle);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    // edit vehicle
    public function edit(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:vehicles,id',
            'license_plate' => 'required|string',
            'brand' => 'required|string',
            'type' => 'required|string',
            'year' => 'required|digits:4|integer|min:1900|max:' . (date('Y')),
            'color' => 'required|string',
            'engine_number' => 'nullable|string',
            'chassis_number' => 'nullable|string',
        ]);

        $user = Auth::user();
        $vehicle = Vehicles::where('user_id', $user->id)->where('id', $request->id)->first();

        if (!$vehicle) {
            return ApiResponse::failed('Vehicle not found or you do not have permission to edit this vehicle.');
        }

        try {
            $vehicle->license_plate = $request->license_plate;
            $vehicle->brand = $request->brand;
            $vehicle->type = $request->type;
            $vehicle->year = $request->year;
            $vehicle->color = $request->color;
            $vehicle->engine_number = $request->engine_number;
            $vehicle->chassis_number = $request->chassis_number;
            $vehicle->save();

            return ApiResponse::success($vehicle);
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    // delete vehicle
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:vehicles,id'
        ]);

        $user = Auth::user();
        $vehicle = Vehicles::where('user_id', $user->id)->where('id', $request->id)->first();

        if (!$vehicle) {
            return ApiResponse::failed('Vehicle not found or you do not have permission to delete this vehicle.');
        }

        try {
            $vehicle->delete();
            return ApiResponse::successMessage('Vehicle deleted successfully.');
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}

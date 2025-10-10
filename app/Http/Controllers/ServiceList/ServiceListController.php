<?php

namespace App\Http\Controllers\ServiceList;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Models\ServiceList;

class ServiceListController extends Controller
{
    public function index()
    {
        $data = ServiceList::all();
        return ApiResponse::onlyEntity($data);
    }

    public function read(Request $request)
    {
        $data = ServiceList::where('id', $request->id)->first();
        if(!$data){
            return ApiResponse::failed('Data not found');
        }
        return ApiResponse::onlyEntity($data);
    }

    public function add(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string|unique:service_lists',
                'description' => 'nullable|string',
                'price' => 'required|numeric',
            ]);

            // create service list
            $serviceList = new ServiceList;
            $serviceList->name = $request->name;
            $serviceList->description = $request->description;
            $serviceList->price = $request->price;
            $serviceList->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function edit(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required|exists:service_lists,id',
                'name' => 'required|string',
                'description' => 'nullable|string',
                'price' => 'required|numeric',
            ]);

            // update service list
            $serviceList = ServiceList::where('id', $request->id)->first();
            if(!$serviceList){
                return ApiResponse::failed('Data not found');
            }
            $serviceList->name = $request->name;
            $serviceList->description = $request->description;
            $serviceList->price = $request->price;
            $serviceList->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required|exists:service_lists,id',
            ]);

            // delete service list
            $data = ServiceList::where('id', $request->id)->first();
            if(!$data){
                return ApiResponse::failed('Data not found');
            }
            $data->delete();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}
